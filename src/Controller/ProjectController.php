<?php

namespace Api\Controller;

use App\Model;
use App\Storage\DataStorage;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Wrong namespace: composer autoload is App\ → src/, so use App\Controller.
 * Controller talks directly to DataStorage; no service layer. Add ProjectService/TaskService for validation
 * No global exception strategy: each action has its own try/catch. Prefer a central handler that maps
 * NotFoundException → 404, ValidationException → 422, with a unified JSON error format.
 */
class ProjectController 
{
    /**
     * @var DataStorage
     */
    private $storage;

    public function __construct(DataStorage $storage)
    {
        $this->storage = $storage;
    }

    /**
     * @param Request $request
     * 
     * @Route("/project/{id}", name="project", method="GET")
     */
    public function projectAction(Request $request)
    {
        try {
            $project = $this->storage->getProjectById($request->get('id'));

            return new Response($project->toJson());
        } catch (Model\NotFoundException $e) {
            //Use JsonResponse for consistent Content-Type and proper encoding.
            return new Response('Not found', 404);
        } catch (\Throwable $e) {
            //No logging — log exception with context (request id) here or in global handler; do not expose internals in response.
            return new Response('Something went wrong', 500);
        }
    }

    /**
     * @param Request $request
     *
     * @Route("/project/{id}/tasks", name="project-tasks", method="GET")
     */
    public function projectTaskPagerAction(Request $request)
    {
        //limit/offset can be null from query string; README says default 10 and 0. Apply defaults and validate.
        //No check if project exists — 404 for non-existent project id is not returned.
        $tasks = $this->storage->getTasksByProjectId(
            $request->get('id'),
            $request->get('limit'),
            $request->get('offset')
        );

        //Use JsonResponse for consistent Content-Type and proper encoding.
        return new Response(json_encode($tasks));
    }

    /**
     * @param Request $request
     *
     * @Route("/project/{id}/tasks", name="project-create-task", method="PUT")
     */
    public function projectCreateTaskAction(Request $request)
    {
		$project = $this->storage->getProjectById($request->get('id'));
		if (!$project) {
			return new JsonResponse(['error' => 'Not found']);
		}
		
		return new JsonResponse(
			$this->storage->createTask($_REQUEST, $project->getId())
		);
    }
}
