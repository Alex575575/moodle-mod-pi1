<?php
// Namensgebung zum Aufrufen
namespace mod_pi1\event;

defined('MOODLE_INTERNAL') || die();

// Deklariert Event als Klasse, die von Moodles \core\event\base erbt
// Nur Events, die von base erben sind 'echte' Moodle-Events (koennen geloggt werden, haben Kontext etc.)
class confetti_triggered extends \core\event\base {
	protected function init() {
		// 'crud' Kennzeichnet die Art der Aktion -> c (create), r(read), u(update), d(delete)
		$this->data['crud']='r';
		// 'edulevel' -> didaktische Ebene LEVEL_PARTICIPATE (Teilnahme), LEVEL_TEACHING (Lehre)
		$this->data['edulevel']=self::LEVEL_PARTICIPATING;
		// Welche DB-Tabelle ist Objekt? -> Tabelle pi1 aus mod/pi1
		$this->data['objecttable']='pi1';
	}

	// Liefert den Namen des Events -> so erscheint das Event in Logs mit dem String aus /lang
	public static function get_name() {
		return get_string('event_confetti_triggered','mod_pi1');
	}

	// Beschreibung in Log
	public function get_description(): string {
		$city=$this->other['city'] ?? '';
		return "User with id '{$this->userid}' fetched weather for '{$city}' in pi1 instance {$this->objectid}.";
	}

	// URL, die in Logs verlinkt wird (Modul-Kontext ID = cmid = contextinstanceid) -> Man kann von log direkt zu Aktivitaet springen
	public function get_url() {
		return new \moodle_url('/mod/pi1/view.php',['id' => $this->contextinstanceid]);
	}

	// Event wird nur mit Zusatzinfo city ausgeloest, sonst coding_exception (Fehlermeldung)
	public function validate_data() {
		parent::validate_data();
		if (!isset($this->other['city'])) {
			throw new \coding_exception("Missing required 'city' in event->other.");
		}
	}

	// Backup?
	public static function get_other_mapping() {
		return false;
	}
}
