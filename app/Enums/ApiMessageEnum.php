<?php
declare(strict_types=1);

namespace App\Enums;

use App\Constants\ApiMessagesConstants;

enum ApiMessageEnum: string
{
    case OK = 'ok';
    case SUCCESS = 'success';
    case CREATED = 'created';
    case UPDATED = 'updated';
    case DELETED = 'deleted';
    case DATA_RETRIEVED = 'data_retrieved';
    case NO_DATA = 'no_data';

    case NOT_FOUND = 'not_found';
    case UNAUTHORIZED = 'unauthorized';
    case FORBIDDEN = 'forbidden';
    case VALIDATION_FAILED = 'validation_failed';
    case SERVER_ERROR = 'server_error';
    case TOO_MANY_REQUESTS = 'too_many_requests';

    case TASK_COMPLETED = 'task_completed';
    case TASK_IN_PROGRESS = 'task_in_progress';
    case TASK_PENDING = 'task_pending';

    public function text(): string
    {
        return __($this->translationKey());
    }

    public function color(): string
    {
        return match ($this) {
            self::OK, self::SUCCESS, self::CREATED, self::UPDATED, self::DELETED, self::TASK_COMPLETED => 'success',
            self::DATA_RETRIEVED, self::NO_DATA, self::TASK_IN_PROGRESS, self::TASK_PENDING => 'info',
            self::VALIDATION_FAILED => 'warning',
            self::FORBIDDEN, self::NOT_FOUND, self::UNAUTHORIZED, self::SERVER_ERROR, self::TOO_MANY_REQUESTS => 'danger',
        };
    }

    public function level(): string
    {
        return match ($this) {
            self::OK, self::SUCCESS, self::CREATED, self::UPDATED, self::DELETED, self::TASK_COMPLETED => 'success',
            self::DATA_RETRIEVED, self::NO_DATA, self::TASK_IN_PROGRESS, self::TASK_PENDING => 'info',
            self::VALIDATION_FAILED => 'warning',
            self::FORBIDDEN, self::NOT_FOUND, self::UNAUTHORIZED, self::SERVER_ERROR, self::TOO_MANY_REQUESTS => 'error',
        };
    }

    public function translationKey(): string
    {
        return match ($this) {
            self::OK => 'api.ok',
            self::SUCCESS => ApiMessagesConstants::SUCCESS,
            self::CREATED => ApiMessagesConstants::CREATED,
            self::UPDATED => ApiMessagesConstants::UPDATED,
            self::DELETED => ApiMessagesConstants::DELETED,
            self::DATA_RETRIEVED => ApiMessagesConstants::DATA_RETRIEVED,
            self::NO_DATA => ApiMessagesConstants::NO_DATA,
            self::NOT_FOUND => ApiMessagesConstants::NOT_FOUND,
            self::UNAUTHORIZED => ApiMessagesConstants::UNAUTHORIZED,
            self::FORBIDDEN => ApiMessagesConstants::FORBIDDEN,
            self::VALIDATION_FAILED => ApiMessagesConstants::VALIDATION_FAILED,
            self::SERVER_ERROR => ApiMessagesConstants::SERVER_ERROR,
            self::TOO_MANY_REQUESTS => ApiMessagesConstants::TOO_MANY_REQUESTS,
            self::TASK_COMPLETED => ApiMessagesConstants::TASK_COMPLETED,
            self::TASK_IN_PROGRESS => ApiMessagesConstants::TASK_IN_PROGRESS,
            self::TASK_PENDING => ApiMessagesConstants::TASK_PENDING,
        };
    }

    public function toArray(): array
    {
        return [
            'key' => $this->value,
            'message' => $this->text(),
            'color' => $this->color(),
            'level' => $this->level(),
        ];
    }
}


