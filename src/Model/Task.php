<?php

namespace App\Model;

/**
 * Same as Project model — returning full row couples API to DB schema. Prefer DTO or explicit serialization with only id, title (per README) to keep contract stable.
 */
class Task implements \JsonSerializable
{
    /**
     * @var array
     * Underscore prefix is not PSR-12; prefer $data.
     */
    private $_data;
    
    public function __construct($data)
    {
        $this->_data = $data;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        // README says task response is only { "id", "title" }. Returning full $_data exposes status, project_id, created_at — consider filtering to match API spec.
        return $this->_data;
    }
}
