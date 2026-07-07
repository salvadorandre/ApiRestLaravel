<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Student',
    type: 'object',
    required: ['name', 'email', 'phone', 'language'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1, readOnly: true),
        new OA\Property(property: 'name', type: 'string', example: 'Juan Pérez'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'juan@example.com'),
        new OA\Property(property: 'phone', type: 'string', example: '5551234567'),
        new OA\Property(property: 'language', type: 'string', example: 'PHP'),
    ]
)]

class Student extends Model
{
    use HasFactory; 
    protected $table = "students";
    
    protected $fillable = [
        "name", 
        "email",
        "phone", 
        "language"
    ]; 

}

