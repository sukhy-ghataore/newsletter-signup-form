<?php

namespace WP\Api;

use WP_REST_Request;
use WP_REST_Response;
use Rakit\Validation\Validator;

class NewsletterApi
{
    /**
     * Method handler for post form submission
     *
     * @param WP_REST_Request $request The WP Request
     */
    public function handle_signup_submission(WP_REST_Request $request)
    {
        $data = json_decode($request->get_body());

        // sanitize and clean data
        $model = [
            "firstname" => sanitize_text_field($data->firstname ?? ""),
            "surname" => sanitize_text_field($data->surname ?? ""),
            "email" => sanitize_email($data->email ?? ""),
        ];

        $validator = new Validator();

        $validation = $validator->make($model, [
            "firstname" => "required",
            "surname" => "required",
            "email" => "required|email",
        ]);

        $validation->validate();

        if ($validation->fails()) {
            return new WP_REST_Response(
                [
                    "error" => true,
                    "code" => "bad_request",
                    "message" => "Validation errors",
                    "errors" => $validation->errors()->firstOfAll(),
                ],
                400
            );
        }

        // send confirmation email
        $subject = "Newsletter Signup Confirmation";
        $message = "
            Hi {$model["firstname"]},

            Thank you for signing up!
        ";

        $headers = ["Content-Type: text/html; charset=UTF-8"];
        if (wp_mail($model["email"], $subject, nl2br($message), $headers)) {
            return new WP_REST_Response(
                [
                    "error" => false,
                    "code" => "success",
                    "message" => "Thank you for subscribing",
                ],
                200
            );
        } else {
            return new WP_REST_Response(
                [
                    "error" => true,
                    "code" => "failed",
                    "message" => "Error sending email",
                ],
                500
            );
        }
    }
}
