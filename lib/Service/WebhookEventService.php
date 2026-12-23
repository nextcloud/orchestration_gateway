<?php

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\OrchestrationGateway\Service;

use Exception;
use OCP\IL10N;

class WebhookEventService {

	public function __construct(
		private IL10N $l10n,
	) {
	}

	/**
	 * Get a parameter schema for an event
	 * @param string $path source path of the event
	 * @return array array of parameters
	 *
	 */
	public function getSchema(string $path): array {
		$events = $this->listEvents();
		if (!in_array($path, array_column($events, 'path'))) {
			throw new Exception('Event not available');
		}

		$filteredEvent = array_filter($events, fn ($value) => $value['path'] === $path);
		$event = reset($filteredEvent);
		$schema = $event['parameters'];
		$schema['authentication'] = 'array';
		return $schema;
	}

	/**
	 * List all events that can be registered as a webhook
	 *
	 * @return array
	 *
	 */
	public function listEvents(): array {

		$events = [];
		if (class_exists('OCA\\Forms\\Events\\FormSubmittedEvent')) {
			$events[] = [
				'name' => 'FormSubmittedEvent',
				'description' => $this->l10n->t('A submission to a form in Nextcloud Forms'),
				'path' => "OCA\Forms\Events\FormSubmittedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'form' => [
							'id' => 'int',
							'hash' => 'string',
							'title' => 'string',
							'description' => 'string',
							'ownerId' => 'string',
							'fileId' => 'string|null',
							'fileFormat' => 'string|null',
							'created' => 'int',
							'access' => 'int',
							'expires' => 'int',
							'isAnonymous' => 'bool',
							'submitMultiple' => 'bool',
							'showExpiration' => 'bool',
							'lastUpdated' => 'int',
							'submissionMessage' => 'string|null',
							'state' => 'int',
						],
						'submission' => [
							'id' => 'int',
							'formId' => 'int',
							'userId' => 'string',
							'timestamp' => 'int',
						],
					]
				],
			];
		}

		if (class_exists('OCA\\Tables\\Event\\RowAddedEvent')) {
			$events[] = [
				'name' => 'RowAddedEvent',
				'description' => $this->l10n->t('A row has been added to a table in Nextcloud Tables'),
				'path' => "OCA\Tables\Event\RowAddedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'tableId' => 'int',
						'rowId' => 'int',
						'previousValues' => ' null|array<int, mixed>',
						'values' => 'null|array<int, mixed>',
					]
				],
			];
		}

		if (class_exists('OCA\\Tables\\Event\\RowDeletedEvent')) {
			$events[] = [
				'name' => 'RowDeletedEvent',
				'description' => $this->l10n->t('A row has been deleted from a table in Nextcloud Tables'),
				'path' => "OCA\Tables\Event\RowDeletedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'tableId' => 'int',
						'rowId' => 'int',
						'previousValues' => ' null|array<int, mixed>',
						'values' => 'null|array<int, mixed>',
					]
				],
			];
		}

		if (class_exists('OCA\\Tables\\Event\\RowUpdatedEvent')) {
			$events[] = [
				'name' => 'RowUpdatedEvent',
				'description' => $this->l10n->t('A row has been updated in a table in Nextcloud Tables'),
				'path' => "OCA\Tables\Event\RowUpdatedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'tableId' => 'int',
						'rowId' => 'int',
						'previousValues' => ' null|array<int, mixed>',
						'values' => 'null|array<int, mixed>',
					]
				],
			];
		}

		if (class_exists('OCP\\Calendar\\Events\\CalendarObjectCreatedEvent')) {
			$events[] = [
				'name' => 'CalendarObjectCreatedEvent',
				'description' => $this->l10n->t('A new object has been created in a Nextcloud calendar'),
				'path' => "OCP\Calendar\Events\CalendarObjectCreatedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'calendarId' => 'int',
						'calendarData' => [
							'id' => 'int',
							'uri' => 'string',
							'{http://calendarserver.org/ns/}getctag' => 'string',
							'{http://sabredav.org/ns}sync-token' => 'int',
							'{urn:ietf:params:xml:ns:caldav}supported-calendar-component-set' => 'Sabre\CalDAV\Xml\Property\SupportedCalendarComponentSet',
							'{urn:ietf:params:xml:ns:caldav}schedule-calendar-transp' => 'Sabre\CalDAV\Xml\Property\ScheduleCalendarTransp',
							'{urn:ietf:params:xml:ns:caldav}calendar-timezone' => 'string|null',
						],
						'shares' => [[
							'href' => 'string',
							'commonName' => 'string',
							'status' => 'int',
							'readOnly' => 'bool',
							'{http://owncloud.org/ns}principal' => 'string',
							'{http://owncloud.org/ns}group-share' => 'bool',
						]],
						'objectData' => [
							'id' => 'int',
							'uri' => 'string',
							'lastmodified' => 'int',
							'etag' => 'string',
							'calendarid' => 'int',
							'size' => 'int',
							'component' => 'string|null',
							'classification' => 'int',
						],
					]
				],
			];
		}

		if (class_exists('OCP\\Calendar\\Events\\CalendarObjectMovedEvent')) {
			$events[] = [
				'name' => 'CalendarObjectMovedEvent',
				'description' => $this->l10n->t('An object has been moved from a Nextcloud calendar to another'),
				'path' => "OCP\Calendar\Events\CalendarObjectMovedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'sourceCalendarId' => 'int',
						'sourceCalendarData' => [
							'id' => 'int',
							'uri' => 'string',
							'{http://calendarserver.org/ns/}getctag' => 'string',
							'{http://sabredav.org/ns}sync-token' => 'int',
							'{urn:ietf:params:xml:ns:caldav}supported-calendar-component-set' => 'Sabre\CalDAV\Xml\Property\SupportedCalendarComponentSet',
							'{urn:ietf:params:xml:ns:caldav}schedule-calendar-transp' => 'Sabre\CalDAV\Xml\Property\ScheduleCalendarTransp',
							'{urn:ietf:params:xml:ns:caldav}calendar-timezone' => 'string|null',
						],
						'targetCalendarId' => 'int',
						'targetCalendarData' => [
							'id' => 'int',
							'uri' => 'string',
							'{http://calendarserver.org/ns/}getctag' => 'string',
							'{http://sabredav.org/ns}sync-token' => 'int',
							'{urn:ietf:params:xml:ns:caldav}supported-calendar-component-set' => 'Sabre\CalDAV\Xml\Property\SupportedCalendarComponentSet',
							'{urn:ietf:params:xml:ns:caldav}schedule-calendar-transp' => 'Sabre\CalDAV\Xml\Property\ScheduleCalendarTransp',
							'{urn:ietf:params:xml:ns:caldav}calendar-timezone' => 'string|null',
						],
						'sourceShares' => [[
							'href' => 'string',
							'commonName' => 'string',
							'status' => 'int',
							'readOnly' => 'bool',
							'{http://owncloud.org/ns}principal' => 'string',
							'{http://owncloud.org/ns}group-share' => 'bool',
						]],
						'targetShares' => [[
							'href' => 'string',
							'commonName' => 'string',
							'status' => 'int',
							'readOnly' => 'bool',
							'{http://owncloud.org/ns}principal' => 'string',
							'{http://owncloud.org/ns}group-share' => 'bool',
						]],
						'objectData' => [
							'id' => 'int',
							'uri' => 'string',
							'lastmodified' => 'int',
							'etag' => 'string',
							'calendarid' => 'int',
							'size' => 'int',
							'component' => 'string|null',
							'classification' => 'int',
						],
					]
				],
			];
		}

		if (class_exists('OCP\\Calendar\\Events\\CalendarObjectMovedToTrashEvent')) {
			$events[] = [
				'name' => 'CalendarObjectMovedToTrashEvent',
				'description' => $this->l10n->t('An object has been moved to the trash in a Nextcloud calendar'),
				'path' => "OCP\Calendar\Events\CalendarObjectMovedToTrashEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'calendarId' => 'int',
						'calendarData' => [
							'id' => 'int',
							'uri' => 'string',
							'{http://calendarserver.org/ns/}getctag' => 'string',
							'{http://sabredav.org/ns}sync-token' => 'int',
							'{urn:ietf:params:xml:ns:caldav}supported-calendar-component-set' => 'Sabre\CalDAV\Xml\Property\SupportedCalendarComponentSet',
							'{urn:ietf:params:xml:ns:caldav}schedule-calendar-transp' => 'Sabre\CalDAV\Xml\Property\ScheduleCalendarTransp',
							'{urn:ietf:params:xml:ns:caldav}calendar-timezone' => 'string|null',
						],
						'shares' => [[
							'href' => 'string',
							'commonName' => 'string',
							'status' => 'int',
							'readOnly' => 'bool',
							'{http://owncloud.org/ns}principal' => 'string',
							'{http://owncloud.org/ns}group-share' => 'bool',
						]],
						'objectData' => [
							'id' => 'int',
							'uri' => 'string',
							'lastmodified' => 'int',
							'etag' => 'string',
							'calendarid' => 'int',
							'size' => 'int',
							'component' => 'string|null',
							'classification' => 'int',
						],
					]
				],
			];
		}

		if (class_exists('OCP\\Calendar\\Events\\CalendarObjectRestoredEvent')) {
			$events[] = [
				'name' => 'CalendarObjectRestoredEvent',
				'description' => $this->l10n->t('An object has been restored from trash in a Nextcloud calendar'),
				'path' => "OCP\Calendar\Events\CalendarObjectRestoredEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'calendarId' => 'int',
						'calendarData' => [
							'id' => 'int',
							'uri' => 'string',
							'{http://calendarserver.org/ns/}getctag' => 'string',
							'{http://sabredav.org/ns}sync-token' => 'int',
							'{urn:ietf:params:xml:ns:caldav}supported-calendar-component-set' => 'Sabre\CalDAV\Xml\Property\SupportedCalendarComponentSet',
							'{urn:ietf:params:xml:ns:caldav}schedule-calendar-transp' => 'Sabre\CalDAV\Xml\Property\ScheduleCalendarTransp',
							'{urn:ietf:params:xml:ns:caldav}calendar-timezone' => 'string|null',
						],
						'shares' => [[
							'href' => 'string',
							'commonName' => 'string',
							'status' => 'int',
							'readOnly' => 'bool',
							'{http://owncloud.org/ns}principal' => 'string',
							'{http://owncloud.org/ns}group-share' => 'bool',
						]],
						'objectData' => [
							'id' => 'int',
							'uri' => 'string',
							'lastmodified' => 'int',
							'etag' => 'string',
							'calendarid' => 'int',
							'size' => 'int',
							'component' => 'string|null',
							'classification' => 'int',
						],
					]
				],
			];
		}

		if (class_exists('OCP\\Calendar\\Events\\CalendarObjectUpdatedEvent')) {
			$events[] = [
				'name' => 'CalendarObjectUpdatedEvent',
				'description' => $this->l10n->t('An object has been changed in a Nextcloud calendar'),
				'path' => "OCP\Calendar\Events\CalendarObjectUpdatedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'calendarId' => 'int',
						'calendarData' => [
							'id' => 'int',
							'uri' => 'string',
							'{http://calendarserver.org/ns/}getctag' => 'string',
							'{http://sabredav.org/ns}sync-token' => 'int',
							'{urn:ietf:params:xml:ns:caldav}supported-calendar-component-set' => 'Sabre\CalDAV\Xml\Property\SupportedCalendarComponentSet',
							'{urn:ietf:params:xml:ns:caldav}schedule-calendar-transp' => 'Sabre\CalDAV\Xml\Property\ScheduleCalendarTransp',
							'{urn:ietf:params:xml:ns:caldav}calendar-timezone' => 'string|null',
						],
						'shares' => [[
							'href' => 'string',
							'commonName' => 'string',
							'status' => 'int',
							'readOnly' => 'bool',
							'{http://owncloud.org/ns}principal' => 'string',
							'{http://owncloud.org/ns}group-share' => 'bool',
						]],
						'objectData' => [
							'id' => 'int',
							'uri' => 'string',
							'lastmodified' => 'int',
							'etag' => 'string',
							'calendarid' => 'int',
							'size' => 'int',
							'component' => 'string|null',
							'classification' => 'int',
						],
					]
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\BeforeNodeCreatedEvent')) {
			$events[] = [
				'name' => 'BeforeNodeCreatedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) will be created'),
				'path' => "OCP\Files\Events\Node\BeforeNodeCreatedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\BeforeNodeTouchedEvent')) {
			$events[] = [
				'name' => 'BeforeNodeTouchedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) will be changed'),
				'path' => "OCP\Files\Events\Node\BeforeNodeTouchedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\BeforeNodeWrittenEvent')) {
			$events[] = [
				'name' => 'BeforeNodeWrittenEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) will be written'),
				'path' => "OCP\Files\Events\Node\BeforeNodeWrittenEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\BeforeNodeReadEvent')) {
			$events[] = [
				'name' => 'BeforeNodeReadEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) will be read'),
				'path' => "OCP\Files\Events\Node\BeforeNodeReadEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\BeforeNodeDeletedEvent')) {
			$events[] = [
				'name' => 'BeforeNodeDeletedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) will be deleted'),
				'path' => "OCP\Files\Events\Node\BeforeNodeDeletedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\BeforeNodeCopiedEvent')) {
			$events[] = [
				'name' => 'BeforeNodeCopiedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) will be copied'),
				'path' => "OCP\Files\Events\Node\BeforeNodeCopiedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'source' => ['id' => 'string', 'path' => 'string'],
						'target' => ['id' => 'string', 'path' => 'string'],
					],
				],
			];

		}

		if (class_exists('OCP\\Files\\Events\\Node\\BeforeNodeRestoredEvent')) {
			$events[] = [
				'name' => 'BeforeNodeRestoredEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) will be restored'),
				'path' => "OCP\Files\Events\Node\BeforeNodeRestoredEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'source' => ['id' => 'string', 'path' => 'string'],
						'target' => ['id' => 'string', 'path' => 'string'],
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\BeforeNodeRenamedEvent')) {
			$events[] = [
				'name' => 'BeforeNodeRenamedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) will be renamed'),
				'path' => "OCP\Files\Events\Node\BeforeNodeRenamedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'source' => ['id' => 'string', 'path' => 'string'],
						'target' => ['id' => 'string', 'path' => 'string'],
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\NodeCreatedEvent')) {
			$events[] = [
				'name' => 'NodeCreatedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) has been created'),
				'path' => "OCP\Files\Events\Node\NodeCreatedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\NodeTouchedEvent')) {
			$events[] = [
				'name' => 'NodeTouchedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) has been changed'),
				'path' => "OCP\Files\Events\Node\NodeTouchedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];

		}

		if (class_exists('OCP\\Files\\Events\\Node\\NodeWrittenEvent')) {
			$events[] = [
				'name' => 'NodeWrittenEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) has been written'),
				'path' => "OCP\Files\Events\Node\NodeWrittenEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];

		}

		if (class_exists('OCP\\Files\\Events\\Node\\NodeDeletedEvent')) {
			$events[] = [
				'name' => 'NodeDeletedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) has been deleted'),
				'path' => "OCP\Files\Events\Node\NodeDeletedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'node' => ['id' => 'string', 'path' => 'string']
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\NodeCopiedEvent')) {
			$events[] = [
				'name' => 'NodeCopiedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) has been copied'),
				'path' => "OCP\Files\Events\Node\NodeCopiedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'source' => ['id' => 'string', 'path' => 'string'],
						'target' => ['id' => 'string', 'path' => 'string'],
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\NodeRestoredEvent')) {
			$events[] = [
				'name' => 'NodeRestoredEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) has been restored'),
				'path' => "OCP\Files\Events\Node\NodeRestoredEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'source' => ['id' => 'string', 'path' => 'string'],
						'target' => ['id' => 'string', 'path' => 'string'],
					],
				],
			];
		}

		if (class_exists('OCP\\Files\\Events\\Node\\NodeRenamedEvent')) {
			$events[] = [
				'name' => 'NodeRenamedEvent',
				'description' => $this->l10n->t('A node in Nextcloud (a file/folder/similar) has been renamed'),
				'path' => "OCP\Files\Events\Node\NodeRenamedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'source' => ['id' => 'string', 'path' => 'string'],
						'target' => ['id' => 'string', 'path' => 'string'],
					],
				],
			];
		}

		if (class_exists('OCP\\SystemTag\\TagAssignedEvent')) {
			$events[] = [
				'name' => 'TagAssignedEvent',
				'description' => $this->l10n->t('A tag has been added to an object in Nextcloud'),
				'path' => "OCP\SystemTag\TagAssignedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'objectType' => 'string (e.g. \'files\')',
						'objectIds' => 'string[]',
						'tagId' => 'int[]',
					],
				],
			];
		}

		if (class_exists('OCP\\SystemTag\\TagUnassignedEvent')) {
			$events[] = [
				'name' => 'TagUnassignedEvent',
				'description' => $this->l10n->t('A tag has been removed from an object in Nextcloud'),
				'path' => "OCP\SystemTag\TagUnassignedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'objectType' => 'string (e.g. \'files\')',
						'objectIds' => 'string[]',
						'tagId' => 'int[]',
					],
				],
			];
		}

		if (class_exists('OCA\\Mail\\Events\\MessageSentEvent')) {
			$events[] = [
				'name' => 'MessageSentEvent',
				'description' => $this->l10n->t('A mail has been sent'),
				'path' => "OCA\Mail\Events\MessageSentEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'message' => [
							'id' => 'int',
							'cc' => [
								'id' => 'int',
								'type' => 'int',
								'email' => 'string',
								'label' => 'string',
								'messageId' => 'int',
								'localMessageId' => 'int',
							],
							'to' => [
								'id' => 'int',
								'type' => 'int',
								'email' => 'string',
								'label' => 'string',
								'messageId' => 'int',
								'localMessageId' => 'int',
							],
							'bcc' => [
								'id' => 'int',
								'type' => 'int',
								'email' => 'string',
								'label' => 'string',
								'messageId' => 'int',
								'localMessageId' => 'int',
							],
							'raw' => 'string',
							'from' => [
								'id' => 'int',
								'type' => 'int',
								'email' => 'string',
								'label' => 'string',
								'messageId' => 'int',
								'localMessageId' => 'int',
							],
							'type' => 'int',
							'failed' => 'bool',
							'isHtml' => 'bool',
							'sendAt' => 'int',
							'status' => 'int',
							'aliasId' => 'int',
							'subject' => 'string',
							'bodyHtml' => 'string',
							'accountId' => 'int',
							'bodyPlain' => 'string',
							'isPgpMime' => 'bool',
							'smimeSign' => 'bool',
							'updatedAt' => 'int',
							'editorBody' => 'string',
							'requestMdn' => 'bool',
							'attachments' => [
								'type' => 'string',
								'messageId' => 'int',
								'fileName' => 'string',
								'mimeType' => 'string',
							],
							'smimeEncrypt' => 'bool',
							'inReplyToMessageId' => 'int',
							'smimeCertificateId' => 'int',
						],
					],
				],
			];
		}

		if (class_exists('OCA\\Mail\\Events\\MessageDeletedEvent')) {
			$events[] = [
				'name' => 'MessageDeletedEvent',
				'description' => $this->l10n->t('A mail has been deleted'),
				'path' => "OCA\Mail\Events\MessageDeletedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'accountId' => 'int',
						'mailboxId' => 'int',
						'messageId' => 'int',
					],
				],
			];
		}

		if (class_exists('OCA\\Mail\\Events\\MessageFlaggedEvent')) {
			$events[] = [
				'name' => 'MessageFlaggedEvent',
				'description' => $this->l10n->t('A mail has been flagged'),
				'path' => "OCA\Mail\Events\MessageFlaggedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'accountId' => 'int',
						'mailboxId' => 'int',
						'messageId' => 'int',
						'flag' => 'string',
						'set' => 'bool',
					],
				],
			];
		}

		if (class_exists('OCA\\Mail\\Events\\NewMessageReceivedEvent')) {
			$events[] = [
				'name' => 'NewMessageReceivedEvent',
				'description' => $this->l10n->t('A new mail has been received'),
				'path' => "OCA\Mail\Events\NewMessageReceivedEvent",
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'messageUri' => 'string',
						'message' => [
							'uid' => 'int',
							'cc' => [
								'id' => 'int',
								'type' => 'int',
								'email' => 'string',
								'label' => 'string',
								'messageId' => 'int',
								'localMessageId' => 'int',
							],
							'to' => [
								'id' => 'int',
								'type' => 'int',
								'email' => 'string',
								'label' => 'string',
								'messageId' => 'int',
								'localMessageId' => 'int',
							],
							'bcc' => [
								'id' => 'int',
								'type' => 'int',
								'email' => 'string',
								'label' => 'string',
								'messageId' => 'int',
								'localMessageId' => 'int',
							],
							'from' => [
								'id' => 'int',
								'type' => 'int',
								'email' => 'string',
								'label' => 'string',
								'messageId' => 'int',
								'localMessageId' => 'int',
							],
							'tags' => 'string[]',
							'flags' => [
								'seen' => 'bool',
								'$junk' => 'bool',
								'draft' => 'bool',
								'deleted' => 'bool',
								'flagged' => 'bool',
								'$mdnsent' => 'bool',
								'$notjunk' => 'bool',
								'answered' => 'bool',
								'forwarded' => 'bool',
								'important' => 'bool',
								'hasAttachments' => 'bool',
							],
							'avatar' => 'string',
							'dateInt' => 'int',
							'subject' => 'string',
							'summary' => 'string',
							'encrypted' => 'bool',
							'inReplyTo' => 'string',
							'mailboxId' => 'int',
							'messageId' => 'string',
							'databaseId' => 'int',
							'mentionsMe' => 'bool',
							'references' => 'string[]',
							'attachments' => [
								'type' => 'string',
								'messageId' => 'int',
								'fileName' => 'string',
								'mimeType' => 'string',
							],
							'imipMessage' => 'bool',
							'previewText' => 'string',
							'threadRootId' => 'string',
							'fetchAvatarFromClient' => 'bool',
						]
					],
				],
			];
		}

		if (class_exists('OCA\\Webforms\\Event\\EntryCreatedEvent')) {
			$events[] = [
				'name' => 'EntryCreatedEvent',
				'description' => $this->l10n->t('A response to a form in Advanced Webforms was submitted'),
				'path' => 'OCA\Webforms\Event\EntryCreatedEvent',
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'event' => 'string',
						'formId' => 'int',
						'formTitle' => 'string',
						'ownerId' => 'string',
						'versionId' => 'int',
						'entryId' => 'int',
						'submittedAt' => 'string',
						'userId' => 'string|null',
						'waitlisted' => 'bool',
						'data' => 'array',
					],
				],
			];
		}

		if (class_exists('OCA\\Webforms\\Event\\EntryDeletedEvent')) {
			$events[] = [
				'name' => 'EntryDeletedEvent',
				'description' => $this->l10n->t('A response to a form in Advanced Webforms was deleted'),
				'path' => 'OCA\Webforms\Event\EntryDeletedEvent',
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'event' => 'string',
						'formId' => 'int',
						'formTitle' => 'string',
						'ownerId' => 'string',
						'versionId' => 'int',
						'entryId' => 'int',
						'deletedBy' => 'string',
					],
				],
			];
		}

		if (class_exists('OCA\\Webforms\\Event\\EntryStatusChangedEvent')) {
			$events[] = [
				'name' => 'EntryStatusChangedEvent',
				'description' => $this->l10n->t('The status of a response in Advanced Webforms has changed'),
				'path' => 'OCA\Webforms\Event\EntryStatusChangedEvent',
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'event' => 'string',
						'formId' => 'int',
						'formTitle' => 'string',
						'ownerId' => 'string',
						'versionId' => 'int',
						'entryId' => 'int',
						'status' => 'string|null',
						'previousStatus' => 'string|null',
						'changedBy' => 'string',
					],
				],
			];
		}

		if (class_exists('OCA\\Webforms\\Event\\EntryPromotedEvent')) {
			$events[] = [
				'name' => 'EntryPromotedEvent',
				'description' => $this->l10n->t('A response in Advanced Webforms was moved off the waiting list'),
				'path' => 'OCA\Webforms\Event\EntryPromotedEvent',
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'event' => 'string',
						'formId' => 'int',
						'formTitle' => 'string',
						'ownerId' => 'string',
						'versionId' => 'int',
						'entryId' => 'int',
						'promotedBy' => 'string',
					],
				],
			];
		}

		if (class_exists('OCA\\Webforms\\Event\\FormPublishedEvent')) {
			$events[] = [
				'name' => 'FormPublishedEvent',
				'description' => $this->l10n->t('A form in Advanced Webforms was published'),
				'path' => 'OCA\Webforms\Event\FormPublishedEvent',
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'event' => 'string',
						'formId' => 'int',
						'formTitle' => 'string',
						'ownerId' => 'string',
						'versionId' => 'int',
						'versionNumber' => 'int',
						'newVersion' => 'bool',
						'publicToken' => 'string|null',
					],
				],
			];
		}

		if (class_exists('OCA\\Webforms\\Event\\FormStatusChangedEvent')) {
			$events[] = [
				'name' => 'FormStatusChangedEvent',
				'description' => $this->l10n->t('The status of a form in Advanced Webforms has changed'),
				'path' => 'OCA\Webforms\Event\FormStatusChangedEvent',
				'parameters' => [
					'user' => ['uid' => 'string', 'displayName' => 'string'],
					'time' => 'int',
					'event' => [
						'class' => 'string',
						'event' => 'string',
						'formId' => 'int',
						'formTitle' => 'string',
						'ownerId' => 'string',
						'status' => 'string',
						'previousStatus' => 'string',
					],
				],
			];
		}

		return $events;
	}
}
