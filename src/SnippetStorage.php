<?php

namespace Drupal\devel_php_save;

use Drupal\Core\Database\Connection;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Service to manage CRUD operations for PHP snippets.
 */
class SnippetStorage {
  use StringTranslationTrait;

  protected $database;
  protected $currentUser;

  public function __construct(Connection $database, AccountInterface $current_user) {
    $this->database = $database;
    $this->currentUser = $current_user;
  }

  public function hasSavePermission() {
    return $this->currentUser->hasPermission('access devel execute php');
  }

  public function saveSnippet($label, $code) {
    if (!$this->hasSavePermission()) {
      throw new \Exception($this->t('Permission refusée.'));
    }

    $code = preg_replace('/^\s*<\?(php)?/i', '', $code);
    
    // Utilisation de la constante globale pour le temps de requête.
    $time = \Drupal::request()->server->get('REQUEST_TIME');

    return $this->database->insert('devel_php_snippets')
      ->fields([
        'label' => $label,
        'code' => $code,
        'uid' => $this->currentUser->id(),
        'created' => $time,
      ])
      ->execute();
  }

  public function loadSnippet($id) {
    return $this->database->select('devel_php_snippets', 's')
      ->fields('s', ['code'])
      ->condition('id', $id)
      ->execute()
      ->fetchField();
  }

  public function loadAllSnippets() {
    return $this->database->select('devel_php_snippets', 's')
      ->fields('s', ['id', 'label', 'created'])
      ->orderBy('created', 'DESC')
      ->execute()
      ->fetchAll();
  }
  
  public function deleteSnippet($id) {
    return $this->database->delete('devel_php_snippets')
      ->condition('id', (int) $id)
      ->execute();
  }
}