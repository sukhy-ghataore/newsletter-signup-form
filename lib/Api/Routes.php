<?php

namespace WP\Api;

use WP_REST_Request;
use WP_REST_Response;

class Routes
{
    public function __construct()
    {
        add_action("rest_api_init", [$this, "init_routes"]);
    }
    /**
     * Init routes
     */
    public function init_routes()
    {
        // poll api
        $this->route("POST", "api/v1", "/newsletter-signup", [
            "\WP\Api\NewsletterApi",
            "handle_signup_submission",
        ]);
    }
    /**
     * Register a new rest route
     *
     * @param string $method HTTP method GET/POST etc
     * @param string $namespace Namespace for route
     * @param string $route The route
     * @param callable $callback Callback function/method
     */
    public function route(
        string $method,
        string $namespace,
        string $route,
        array $callback
    ) {
        register_rest_route($namespace, $route, [
            "methods" => $method,
            "callback" => [new ($callback[0])(), $callback[1]],
            "permission_callback" => function (WP_REST_Request $request) {
                $nonce = $request->get_header("X-WP-Nonce");

                if (!wp_verify_nonce($nonce, "wp_rest")) {
                    return new WP_REST_Response(
                        [
                            "error" => true,
                            "code" => "unauthorized",
                            "message" => "Invalid nonce",
                        ],
                        401
                    );
                }

                return true;
            },
        ]);
    }
}
