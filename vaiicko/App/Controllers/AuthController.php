<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the admin dashboard.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        $logged = null;
        if ($request->isPost()) {
            $username = $request->post('username');
            $password = $request->post('password');
            $logged = is_string($username) && is_string($password)
                && $this->app->getAuthenticator()->login($username, $password);
            if ($logged) {
                return $this->redirect($this->url('exercise.index'));
            }
        }

        $message = $logged === false ? 'Nesprávne používateľské meno alebo heslo.' : null;
        return $this->html(compact("message"));
    }

    public function register(Request $request): Response
    {
        $message = null;
        if ($request->isPost()) {
            $firstName = $request->post('first_name');
            $lastName = $request->post('last_name');
            $username = $request->post('username');
            $email = $request->post('email');
            $password = $request->post('password');
            $passwordConfirmation = $request->post('password_confirmation');

            $firstNameLength = is_string($firstName)
                ? preg_match_all('/./us', trim($firstName))
                : false;
            $lastNameLength = is_string($lastName)
                ? preg_match_all('/./us', trim($lastName))
                : false;

            if (!is_string($firstName) || trim($firstName) === ''
                || $firstNameLength === false || $firstNameLength > 50
                || !is_string($lastName) || trim($lastName) === ''
                || $lastNameLength === false || $lastNameLength > 50
            ) {
                $message = 'Meno a priezvisko sú povinné a môžu mať najviac 50 znakov.';
            } elseif (!is_string($username) || !preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
                $message = 'Používateľské meno musí mať 3 až 50 znakov (písmená, čísla alebo _).';
            } elseif (!is_string($email) || strlen($email) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $message = 'Zadajte platnú e-mailovú adresu.';
            } elseif (!is_string($password) || strlen($password) < 8) {
                $message = 'Heslo musí mať aspoň 8 znakov.';
            } elseif (!is_string($passwordConfirmation) || $password !== $passwordConfirmation) {
                $message = 'Zadané heslá sa nezhodujú.';
            } elseif (User::getCount('username = ? OR email = ?', [$username, $email]) > 0) {
                $message = 'Používateľské meno alebo e-mail sa už používa.';
            } else {
                $user = new User();
                $user->firstName = trim($firstName);
                $user->lastName = trim($lastName);
                $user->username = $username;
                $user->email = $email;
                $user->passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $user->role = 'user';
                $user->save();

                $this->app->getAuthenticator()->login($username, $password);
                return $this->redirect($this->url('exercise.index'));
            }
        }

        return $this->html(compact('message'));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->html();
    }
}
