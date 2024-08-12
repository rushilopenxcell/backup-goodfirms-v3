<?php

namespace App\Models;

use Exception;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use MongoDB\BSON\ObjectID;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Eloquent\Builder as MongoDBEloquentBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * @method EloquentModel|EloquentBuilder firstOrFail($columns = ['*']) Execute the query and get the first result or throw an exception.
 *
 * @method static EloquentBuilder find($value)
 * @method static EloquentBuilder where($column, $operator = null, $value = null, $boolean = 'and') Add a basic where clause to the query.
 * @method static QueryBuilder whereIn($column, $values)
 * @method static MongoDBEloquentBuilder raw($expression)
 * @method static EloquentBuilder|EloquentModel create(array $attributes = [])
 */
class MongoApp extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    /**
     * The name of the "created at" column.
     *
     * @var string|null
     */
    const CREATED_AT = 'created';

    /**
     * The name of the "updated at" column.
     *
     * @var string|null
     */
    const UPDATED_AT = 'updated';

    public static function isValidObjectId($id): bool
    {
        if ($id instanceof ObjectID) {
            return true;
        }

        try {
            new ObjectID($id);
            return true;
        } catch (Exception) {
            return false;
        }
    }

    /**
     * @throws ValidationException
     */
    protected static function validate_with_prefix(array $data, array $rules, string $error_prefix = '', array $messages = [], array $customAttributes = []): array
    {
        $validator = Validator::make($data, $rules, $messages, $customAttributes);
        if ($validator->fails()) {
            $validation_errors = $validator->errors()->getMessages();

            throw ValidationException::withMessages($validation_errors);
        }
        return $validator->validated();
    }
}
