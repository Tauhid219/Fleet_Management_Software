<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Base class of every API controller. A request must carry a valid token of an
 * admin user unless the method is listed in $public_methods.
 */
class MY_Controller extends CI_Controller
{
    /** Methods of the child controller that need no token. */
    protected $public_methods = [];

    /** The logged in admin: id, name, email, role. */
    protected $current_user;

    public function __construct()
    {
        parent::__construct();
        $this->send_cors_headers();

        if ($this->input->method() === 'options') {
            http_response_code(204);
            exit;
        }
        if (!in_array($this->router->fetch_method(), $this->public_methods, true)) {
            $this->require_admin();
        }
    }

    private function send_cors_headers()
    {
        $origin = (string) $this->input->server('HTTP_ORIGIN');
        header('Vary: Origin');
        if (in_array($origin, $this->config->item('cors_origins'), true)) {
            header('Access-Control-Allow-Origin: ' . $origin);
            header('Access-Control-Allow-Headers: Authorization, Content-Type');
            header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        }
    }

    private function require_admin()
    {
        try {
            $token = JWT::decode(
                (string) $this->input->get_request_header('Authorization'),
                new Key($this->config->item('encryption_key'), 'HS256')
            );
        } catch (Exception $e) {
            $this->deny(401, 'Please log in again.');
        }

        // The role is read from the database, so a deleted or demoted user
        // loses access at once instead of when the token expires.
        $user = isset($token->data->id) ? $this->Admin_model->find($token->data->id) : null;
        if (!$user) {
            $this->deny(401, 'Please log in again.');
        }
        if ($user->role !== 'admin') {
            $this->deny(403, 'You do not have permission to do this.');
        }
        $this->current_user = $user;
    }

    private function deny($status, $msg)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode(['msg' => $msg, 'status' => false]);
        exit;
    }
}
