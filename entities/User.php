<?php

declare(strict_types=1);

namespace entities;

use peps\core\DBALException;
use peps\core\Entity;
use peps\core\LoggableUser;
use peps\core\LoggableUserException;
use peps\core\DBAL;

/**
 * Entité User.
 * Toutes les propriétés à null par défaut pour les éventuels formulaires de saisie.
 *
 * @see Entity
 */
class User extends Entity implements LoggableUser
{
	/**
	 * @var int|null PK.
	 */
	public ?int $idUser = null;

	/**
	 * @var string|null Identifiant.
	 */
	public ?string $log = null;

	/**
	 * @var string|null Mot de passe TOUJOURS chiffré.
	 */
	public ?string $pwd = null;

	/**
	 * @var string|null Nom.
	 */
	public ?string $lastName = null;

	/**
	 * @var string|null Prénom.
	 */
	public ?string $firstName = null;

	/**
	 * @var self|null Instance de l'utilisateur logué, en cache pour lazy loading.
	 */
	protected static ?self $loggedUser = null;

	/**
	 * Constructeur.
	 * 
	 * @param int $idUser PK.
	 */
	public function __construct(int $idUser = null)
	{
		$this->idUser = $idUser;
	}

	/**
	 * {@inheritDoc}
	 * @throws DBALException|LoggableUserException
	 */
	public function login(string $clearPwd): void
	{
		// Si identifiant ou mot de passe clair non renseignés, exception.
		if (!$this->log || !$clearPwd) {
			throw new LoggableUserException("Missing id or password.");
		}

		// Tenter de récupérer l'utilisateur à partir de son identifiant.
		$user = self::findOneBy(['log' => $this->log]);

		// Si aucun utilisateur correspondant, exception.
		if (!$user) {
			throw new LoggableUserException("No such user exists.");
		}

		// Si mot de passe incorrect, exception.
		if (!password_verify($clearPwd, $user->pwd)) {
			throw new LoggableUserException("Wrong password.");
		}

		// Sauvegarder l'idUser de l'utilisateur en variable de session.
		$_SESSION['idUser'] = $user->idUser;
		self::$loggedUser = $user;
	}

	/**
	 * {@inheritDoc}
	 * @throws DBALException
	 */
	public static function getLoggedUser(): ?static
	{
		// Si $loggedUser non renseigné mais idUser présent en session, créer le user, l'hydrater et le stocker.
		if (self::$loggedUser !== null) {
			return self::$loggedUser;
		}
		if (isset($_SESSION['idUser'])) {
			$user = new self((int)$_SESSION['idUser']);
			if ($user->hydrate()) {
				self::$loggedUser = $user;
				return $user;
			}
		}
		// Sinon : si $loggedUser renseigné, le retourner, sinon retourner null.
		return null;
	}
}
