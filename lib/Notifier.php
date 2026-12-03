<?php
/**
 * Nextcloud - passman
 *
 * @copyright Copyright (c) 2016, Sander Brand (brantje@gmail.com)
 * @copyright Copyright (c) 2016, Marcos Zuriaga Miguel (wolfi@wolfi.es)
 * @license GNU AGPL version 3 or any later version
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 *
 */

namespace OCA\Passman;

use OCA\Passman\AppInfo\Application;
use OCP\IURLGenerator;
use OCP\L10N\IFactory;
use OCP\Notification\INotification;
use OCP\Notification\INotifier;
use OCP\Notification\UnknownNotificationException;

class Notifier implements INotifier {

	public function __construct(
		protected IFactory $factory,
		protected IURLGenerator $url,
	) {
	}

	/**
	 * @param INotification $notification
	 * @param string $languageCode The code of the language that should be used to prepare the notification
	 */
	public function prepare(INotification $notification, string $languageCode): INotification {
		if ($notification->getApp() !== Application::APP_ID) {
			// Not my app => throw
			throw new UnknownNotificationException();
		}

		// Read the language from the notification
		$l = $this->factory->get(Application::APP_ID, $languageCode);

		// Set the icon for the notification
		$notification->setIcon(
			$this->url->getAbsoluteURL($this->url->imagePath('passman', 'app-dark.svg'))
		);

		switch ($notification->getSubject()) {
			// Deal with known subjects
			case 'credential_expired':
				$notification->setParsedSubject(
					(string)$l->t('Your credential "%s" expired, click here to update the credential.', $notification->getSubjectParameters())
				);

				// Deal with the actions for a known subject
				foreach ($notification->getActions() as $action) {
					switch ($action->getLabel()) {
						case 'remind':
							$action->setParsedLabel(
								(string)$l->t('Remind me later')
							);
							break;

						case 'ignore':
							$action->setParsedLabel(
								(string)$l->t('Ignore')
							);
							break;
					}

					$notification->addParsedAction($action);
				}
				return $notification;


			case 'credential_shared':
				$notification->setParsedSubject(
					(string)$l->t('%1$s shared "%2$s" with you. Click here to accept', $notification->getSubjectParameters())
				);

				// Deal with the actions for a known subject
				foreach ($notification->getActions() as $action) {
					switch ($action->getLabel()) {
						case 'decline':
							$action->setParsedLabel(
								(string)$l->t('Decline')
							);
							break;
					}

					$notification->addParsedAction($action);
				}
				return $notification;

			case 'credential_share_denied':
				$notification->setParsedSubject(
					(string)$l->t('%1$s has declined your share request for "%2$s".', $notification->getSubjectParameters())
				);
				return $notification;

			case 'credential_share_accepted':
				$notification->setParsedSubject(
					(string)$l->t('%1$s has accepted your share request for "%2$s".', $notification->getSubjectParameters())
				);
				return $notification;
			default:
				// Unknown subject => Unknown notification => throw
				throw new UnknownNotificationException();
		}
	}

	/**
	 * Identifier of the notifier
	 *
	 * @return string
	 */
	public function getID(): string {
		return Application::APP_ID;
	}

	/**
	 * Human readable name describing the notifier
	 *
	 * @return string
	 */
	public function getName(): string {
		return $this->factory->get(Application::APP_ID)->t(Application::APP_LABEL);
	}
}
