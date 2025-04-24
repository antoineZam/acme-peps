<?php

declare(strict_types=1);

namespace controllers;

use entities\User;
use peps\core\DBALException;
use peps\core\Router;
use peps\core\RouterException;
use peps\core\LoggableUserException;

/**
 * Classe 100% statique de gestion des utilisateurs.
 *
 * @see User
 */
final class UserController
{
	/**
	 * Constructeur privé.
	 */
	private function __construct()
	{
	}

	/**
	 * Affiche le formulaire de connexion.
	 *
	 * GET /user/signin
	 *
	 * @return void
	 * @throws RouterException
	 */
	public static function signin(): void
	{
		require 'views/user/signin.php';
	}

	/**
	 * Connecte l'utilisateur si possible puis redirige.
	 *
	 * POST /user/login
	 *
	 * @throws DBALException|RouterException
	 * @return void
	 */
	public static function login(): void
	{
		// Initialiser le tableau des messages d'erreur.
		$error = [];

		// Créer un utilisateur.
		$user = new User();

		// Récupérer les données POST.
		$user->log = $_POST['log'] ?? null;
		$clearPwd = $_POST['pwd'] ?? null;

		// Vérifier la validité du login et du mot de passe.
		if (!$user->log || !$clearPwd) {
			$errors[] = 'Missing id or password.';
			require 'views/user/signin.php';
			return;
		}

		// Tenter le login.
		try {
			$user->login($clearPwd);
		} catch (LoggableUserException $e) {
			// Login incorrect, afficher de nouveau le formulaire avec le message d'erreur.
			$error[] = $e->getMessage();
			require 'views/user/signin.php';
			return;
		} catch (DBALException $e) {
			$error[] = $e->getMessage();
			require 'views/user/signin.php';
			return;
		}

		// Login OK, rediriger vers l'accueil.
		Router::redirect('home/index');
		exit;
	}

	/**
	 * Déconnecte l'utilisateur puis redirige.
	 *
	 * GET user/logout
	 *
	 * @return void
	 */
	public static function logout(): void
	{
		// Détruire les variables de session.
		session_destroy();
		// Rediriger vers l'accueil.
		Router::redirect('home/index');
	}
}
