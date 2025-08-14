<?php

declare(strict_types=1);

namespace App\Constants;

class ApiMessagesConstants
{
    public const SUCCESS = 'messages.success';
    public const CREATED = 'messages.created';
    public const UPDATED = 'messages.updated';
    public const DELETED = 'messages.deleted';
    public const DATA_RETRIEVED = 'messages.data_retrieved';
    public const NO_DATA = 'messages.no_data';

    public const NOT_FOUND = 'messages.not_found';
    public const UNAUTHORIZED = 'messages.unauthorized';
    public const FORBIDDEN = 'messages.forbidden';
    public const VALIDATION_FAILED = 'messages.validation_failed';
    public const SERVER_ERROR = 'messages.server_error';
    public const TOO_MANY_REQUESTS = 'messages.too_many_requests';

    public const TASK_COMPLETED = 'tasks.completed';
    public const TASK_IN_PROGRESS = 'tasks.in_progress';
    public const TASK_PENDING = 'tasks.pending';
}
