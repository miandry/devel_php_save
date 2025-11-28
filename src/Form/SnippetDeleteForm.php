<?php

namespace Drupal\devel_php_save\Form;

use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\devel_php_save\SnippetStorage;

/**
 * Provides a confirmation form for deleting a single snippet.
 */
class SnippetDeleteForm extends ConfirmFormBase {

  protected $snippetStorage;
  protected $id;
  
  public function __construct(SnippetStorage $snippet_storage) {
    $this->snippetStorage = $snippet_storage;
  }
  
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('devel_php_save.snippet_storage')
    );
  }

  public function getFormId() {
    return 'devel_php_save_delete_form';
  }

  public function getQuestion() {
    // UX Improvement: Message clair demandant confirmation.
    return $this->t('Êtes-vous certain de vouloir supprimer le snippet ID: %id ?', ['%id' => $this->id]);
  }
  
  public function getCancelText() {
    return $this->t('Annuler');
  }
  
  public function getConfirmText() {
    return $this->t('Supprimer le snippet');
  }

  public function getCancelUrl() {
    return new Url('devel_php_save.snippets');
  }

  public function buildForm(array $form, FormStateInterface $form_state, $id = NULL) {
    $this->id = $id;
    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $deleted = $this->snippetStorage->deleteSnippet($this->id);

    if ($deleted) {
      $this->messenger()->addStatus($this->t('Le snippet ID: %id a été supprimé.', ['%id' => $this->id]));
    }
    else {
      $this->messenger()->addError($this->t('Impossible de supprimer le snippet ID: %id. Il est peut-être déjà supprimé.', ['%id' => $this->id]));
    }

    $form_state->setRedirect('devel_php_save.snippets');
  }
}