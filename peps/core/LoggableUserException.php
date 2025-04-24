<?php

declare(strict_types=1);

namespace peps\core;

use Exception;

/**
 * Exceptions en lien avec LoggableUser.
 * Classe 100% statique.
 *
 * @see LoggableUser
 */
final class LoggableUserException extends Exception
{
	// Messages d'erreur.
	public const WRONG_LOGIN = "Identifiant ou mot de passe absents ou invalides.";
}
