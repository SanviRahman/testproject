<?php

namespace App\Tools;

class CourseTools
{
    public static function definitions(): array
    {
        return [
            [
                'type' => 'function',
                'name' => 'get_course_info',

                'description' => 'Retrieve course information using a course code. This is a read-only tool.',

                'parameters' => [
                    'type' => 'object',

                    'properties' => [
                        'course_code' => [
                            'type' => 'string',
                            'description' => 'The course code, for example CSE101.',
                        ],
                    ],

                    'required' => ['course_code'],
                ],
            ],
        ];
    }
}
