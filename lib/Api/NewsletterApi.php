<?php

namespace WP\Api;

use WP_REST_Request;
use WP_REST_Response;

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
        $email = sanitize_email($data->email);

        // check to see if email is legit
        if (!is_email($email)) {
            return new WP_REST_Response(
                [
                    "error" => true,
                    "code" => "bad_request",
                    "message" => "Email is invalid",
                ],
                400
            );
        }

        // send confirmation email
        $subject = "Newsletter Signup Confirmation";
        $message = "Thank you for signing up!";

        if (wp_mail($email, $subject, $message)) {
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
