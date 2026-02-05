<?php

namespace App;

/**
 * Entry point is index.php: it creates Application and calls run(). But run() is empty (no routing, no controller call, no response sent), so the application does not actually start: the client gets no meaningful response.
 * No composition root: Application does not receive or create DataStorage/ProjectController. When adding routing, build the dependency graph in index (or a bootstrap) and pass it into Application.
 * run() has no return type declared (e.g. : void or : Response) — should be added for static analysis and class contract.
 */
class Application
{
    public function run()
    {
        // TODO: implement routes initialization, handle request, etc
    }
}
