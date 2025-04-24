<?php

declare(strict_types=1);

namespace peps\core;

/**
 * Interface de connexion des utilisateurs.
 */
interface LoggableUser
{
	/**
	 * Tente de loguer le LoggableUser.
	 *
	 * @param string $clearPwd Mot de passe clair.
	 * @throws LoggableUserException si login incorrect.
	 */
	function login(string $clearPwd): void;

	/**
	 * Retourne le LoggableUser en session ou null si aucun en session.
	 * DEVRAIT utiliser le lazy loading.
	 *
	 * @return static|null LoggableUser en session ou null.
	 */
	static function getLoggedUser(): ?static;
}
