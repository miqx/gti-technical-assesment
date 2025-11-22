<?php

namespace App\Listeners;

use App\Events\TaskActionEvent;
use App\Repositories\Contracts\TaskLogRepositoryInterface;

class LogTaskActions
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }


    /**
     * @param TaskActionEvent $event
     * @return void
     * @throws \Psr\Container\ContainerExceptionInterface
     * @throws \Psr\Container\NotFoundExceptionInterface
     */
    public function handle(TaskActionEvent $event): void
    {
        $taskLogRepository = app()->get(TaskLogRepositoryInterface::class);

        $taskLogRepository->create(
            user: $event->user,
            task: $event->task,
            data: [
                'operation_type' => $event->type,
                'changes' => $event->changes,
            ]
        );
    }
}
