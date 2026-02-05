<?php

namespace App\Storage;

use App\Model;

/**
 * DataStorage mixes "how we get a DB connection" with "how we load/save projects and tasks".
 * Prefer: separate repository interfaces (ProjectRepository, TaskRepository) and inject PDO in a composition root.
 * No interface: introduce e.g. ProjectRepositoryInterface so controllers/services depend on abstraction; enables mocks and swapping storage.
 * Transaction boundaries not defined; when you add multi-step ops (e.g. create task + update project), own transactions in service/repository.
 * Both $project_id (snake_case) and $projectId (camelCase) are used for the same concept.
 * Use a single style consistently (e.g. camelCase for variables: $projectId).
 */
class DataStorage
{
    /**
     * @var \PDO
     * Prefer private and inject PDO via constructor for testability and config (host, credentials) outside code.
     */
    public $pdo;

    public function __construct()
    {
        //Password missing; hardcoded credentials. Use env/config (e.g. getenv or a config class).
        $this->pdo = new \PDO('mysql:dbname=task_tracker;host=127.0.0.1', 'user');
    }

    /**
     * @param int $projectId
     * @throws Model\NotFoundException
     */
    public function getProjectById($projectId)
    {
        //Prefer prepared statements for consistency. Here (int) is safe but style is inconsistent with LIMIT placeholders elsewhere.
        $stmt = $this->pdo->query('SELECT * FROM project WHERE id = ' . (int) $projectId);

        if ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            return new Model\Project($row);
        }

        throw new Model\NotFoundException();
    }

    /**
     * @param int $project_id
     * @param int $limit
     * @param int $offset
     */
    public function getTasksByProjectId(int $project_id, $limit, $offset)
    {
        //Prefer prepared statement for all values. $limit/$offset can be null from controller; validate or default (e.g. 10, 0).
        $stmt = $this->pdo->query("SELECT * FROM task WHERE project_id = $project_id LIMIT ?, ?");
        $stmt->execute([$limit, $offset]);

        $tasks = [];
        foreach ($stmt->fetchAll() as $row) {
            $tasks[] = new Model\Task($row);
        }

        return $tasks;
    }

    /**
     * @param array $data
     * @param int $projectId
     * @return Model\Task
     */
    public function createTask(array $data, $projectId)
    {
        $data['project_id'] = $projectId;

        //SQL injection risk — building INSERT from raw array keys/values. Use prepared statement with fixed column list and bound values.
        $fields = implode(',', array_keys($data));
        $values = implode(',', array_map(function ($v) {
            return is_string($v) ? '"' . $v . '"' : $v;
        }, $data));

        $this->pdo->query("INSERT INTO task ($fields) VALUES ($values)");
        //SELECT MAX(id) is racy for concurrent inserts. Use $this->pdo->lastInsertId() after INSERT.
        $data['id'] = $this->pdo->query('SELECT MAX(id) FROM task')->fetchColumn();

        return new Model\Task($data);
    }
}
