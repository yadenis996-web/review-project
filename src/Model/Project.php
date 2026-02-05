<?php

namespace App\Model;

/**
 * Response is the domain model serialized as-is. Prefer response DTOs or explicit toApiArray() returning only documented fields (id, title, created_at)
 */
class Project
{
    /**
     * @var array
     * Underscore prefix is not PSR-12; prefer $data.
     */
    public $_data;
    
    public function __construct($data)
    {
        $this->_data = $data;
    }

    /**
     * @return int
     */
    public function getId()
    {
        return (int) $this->_data['id'];
    }

    /**
     * @return string
     */
    public function toJson()
    {
        // README says task response is only { "id", "title" }. Returning full $_data exposes status, project_id, created_at — consider filtering to match API spec.
        return json_encode($this->_data);
    }
}
