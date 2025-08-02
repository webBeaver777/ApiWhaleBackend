<?php

namespace App\Helpers;

use stdClass;

class Helper
{
    /**
     * Makes a string out of a set of array elements.
     *
     * @return stdClass
     */
    public static function replaceArraysOnStrings($objectContainsArrays)
    {
        if (gettype($objectContainsArrays) === 'string') {
            return $objectContainsArrays;
        }

        if (gettype($objectContainsArrays) === 'array') {
            $objectContainsStrings = new stdClass;
            foreach ($objectContainsArrays as $key => $value) {
                $objectContainsStrings->$key = $value;
            }

            return $objectContainsStrings;
        }

        $objectContainsStrings = new stdClass;
        foreach ($objectContainsArrays->toArray() as $key => $value) {
            $objectContainsStrings->$key = implode($value);
        }

        return $objectContainsStrings;
    }
}
