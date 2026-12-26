<?php
use Firebase\JWT\JWT;
class Login extends MY_Controller
{
    const TOKEN_LIFETIME = 8 * 60 * 60;

    protected $public_methods = ['index'];

    public function index()
    {
        $data=json_decode(file_get_contents("php://input"),true);
        $email=$data['email'] ?? '';
        $password=$data['password'] ?? '';
        $user=is_string($email) && is_string($password) ? $this->Admin_model->login($email,$password) : null;
        if($user){
            $token = array(
                "iss" => base_url(),
                "aud" => base_url(),
                "iat" => time(),
                "exp" => time()+self::TOKEN_LIFETIME,
                "data" => ['name'=>$user->name,'id'=>$user->id]
            );
            $t=JWT::encode($token, $this->config->item('encryption_key'),'HS256');
            $this->output->set_content_type('application/json')->set_output(json_encode(['token'=>$t,'status'=>true]));
        }else{
            $this->output->set_content_type('application/json')->set_output(json_encode(['msg'=>'Wrong email or password.','status'=>false]));
        }
    }
}
