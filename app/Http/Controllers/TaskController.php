<?php

namespace App\Http\Controllers;

use App\Enum\TaskLogTypes;
use App\Events\TaskActionEvent;
use App\Exceptions\TaskUpdateException;
use App\Http\Requests\Task\TaskDestroyRequest;
use App\Http\Requests\Task\TaskIndexRequest;
use App\Http\Requests\Task\TaskRestoreRequest;
use App\Http\Requests\Task\TaskShowRequest;
use App\Http\Requests\Task\TaskStoreRequest;
use App\Http\Requests\Task\TaskUpdateRequest;
use App\Http\Requests\Task\TaskUpdateStatusRequest;
use App\Http\Resources\TaskResource;
use App\Http\Resources\TaskResourceCollection;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{

    /**
     * @param TaskRepositoryInterface $taskRepository
     */
    public function __construct(private TaskRepositoryInterface $taskRepository)
    {

    }

    /**
     * @param TaskIndexRequest $request
     * @return mixed
     */
    public function index(TaskIndexRequest $request) : mixed
    {
        $user = $request->user();

        return new TaskResourceCollection(
            $this->taskRepository
                ->withFilters(
                    filters: $request->validated(),
                    user: $user
                )
                ->paginate(20)
        );
    }

    /**
     * @param TaskShowRequest $request
     * @return mixed
     */
    public function show(TaskShowRequest $request) : mixed
    {
        $task  = $this->taskRepository->findWithRelations(
            id: $request->task->id,
            relations: ['assignedTo', 'tags']
        );

        return new TaskResource($task);
    }

    /**
     * @param TaskStoreRequest $request
     * @return mixed
     */
    public function store(TaskStoreRequest $request) : mixed
    {
        $data = $request->validated();
        $user = null;
        $actionUser = $request->user();

        // Get User if there is one
        if(!empty($data['assigned_to']))
        {
            // instantiate user repository
            $userRepository = app()->get(UserRepositoryInterface::class);
            $user = $userRepository->find($data['assigned_to']);
        }

        // unset user_id from data
        if(array_key_exists('assigned_to', $data))
        {
            unset($data['assigned_to']);
        }

        $task = $this->taskRepository->create(
            data: $data,
            user: $user
        );

        // Log Event
        event(new TaskActionEvent(
            user: $actionUser,
            type: TaskLogTypes::CREATE,
            changes: null,
            task: $task
        ));

        return new TaskResource($task);
    }

    /**
     * @param TaskUpdateRequest $request
     * @return mixed
     * @throws TaskUpdateException
     */
    public function update(TaskUpdateRequest $request) : mixed
    {

        $actionUser = $request->user();
        // do the update
        $task = $this->taskRepository->optimisticUpdate(
            task: $request->task,
            updateData: $request->validated()
        );

        // store changes
        $changes = [
            'original' => $task->getOriginal(),
            'updated' => $task->getChanges(),
        ];

        // Log Event
        event(new TaskActionEvent(
            user: $actionUser,
            type: TaskLogTypes::UPDATE,
            changes: $changes,
            task: $task
        ));
        return new TaskResource($task);
    }

    /**
     * @param TaskUpdateStatusRequest $request
     * @return mixed
     * @throws TaskUpdateException
     */
    public function updateStatus(TaskUpdateStatusRequest $request) : mixed
    {
        $actionUser = $request->user();
        $task = $this->taskRepository->optimisticUpdate(
            task: $request->task,
            updateData: $request->validated()
        );

        // store changes
        $changes = [
            'original' => $task->getOriginal(),
            'updated' => $task->getChanges(),
        ];

        // Log Event
        event(new TaskActionEvent(
            user: $actionUser,
            type: TaskLogTypes::UPDATE,
            changes: $changes,
            task: $task
        ));
        return new TaskResource($task);
    }

    /**
     * @param TaskDestroyRequest $request
     * @return mixed
     */
    public function destroy(TaskDestroyRequest $request) : JsonResponse
    {
        $actionUser = $request->user();
        $request->task->delete();

        // Log Event
        event(new TaskActionEvent(
            user: $actionUser,
            type: TaskLogTypes::DELETE,
            changes: null,
            task: $request->task
        ));

        return response()->json(['message' => 'Task deleted successfully']);
    }

    /**
     * @param TaskRestoreRequest $request
     * @return mixed
     */
    public function restore(TaskRestoreRequest $request) : mixed
    {
        $actionUser = $request->user();
        $task = $this->taskRepository->findWithTrashed($request->task->id);
        $task->restore();

        // Log Event
        event(new TaskActionEvent(
            user: $actionUser,
            type: TaskLogTypes::RESTORE,
            changes: null,
            task: $task
        ));

        return new TaskResource($task);
    }

}
