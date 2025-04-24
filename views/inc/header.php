<?php

namespace inc;

use entities\User;

$loggedUser = User::getLoggedUser();

?>
<header>
	<div class="user">
	<?php if ($loggedUser): ?>
		// Si user en session, afficher son nom, son prénom et le lien de déconnexion.
			<?= htmlspecialchars($loggedUser->lastName) ?> <?= htmlspecialchars($loggedUser->firstName) ?>
			<a href="/user/logout">Déconnexion</a>
		lastName firstName
		<a href="/user/logout">Déconnexion</a>
		<?php else: ?>
		// Sinon, afficher le lien de connexion.
			<a href="/user/signin">Connexion</a>
		<?php endif; ?>
	</div>
</header>
