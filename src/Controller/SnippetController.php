<?php

namespace Drupal\devel_php_save\Controller;
use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Symfony\Component\HttpFoundation\RedirectResponse;



class SnippetController extends ControllerBase {
  public function list() {
    $header = ['ID', 'Nom', 'Créé le', 'Actions'];
    $rows = [];

    $result = \Drupal::database()->select('devel_php_snippets', 's')
      ->fields('s', ['id', 'label', 'created'])
      ->orderBy('created', 'DESC')
      ->execute();

    foreach ($result as $row) {
      $load_url = Url::fromUserInput('/devel/php', ['query' => ['snippet_id' => $row->id]]);
      $load_link = Link::fromTextAndUrl($this->t('Charger'), $load_url)->toString();

      $delete_url = Url::fromRoute('devel_php_save.snippets.delete', ['id' => $row->id]);
      $delete_link = Link::fromTextAndUrl($this->t('Supprimer'), $delete_url)->toString();


      $rows[] = [
        $row->id,
        $row->label,
        date('Y-m-d H:i', $row->created),
        ['data' => ['#markup' => $load_link . ' | ' . $delete_link]],
      ];
    }

    return [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
      '#empty' => $this->t('Aucun snippet sauvegardé.'),
    ];
  }

    /**
   * Supprimer un snippet par ID.
   */
  public function delete($id) {
    $deleted = \Drupal::database()->delete('devel_php_snippets')
      ->condition('id', (int) $id)
      ->execute();

    if ($deleted) {
      $this->messenger()->addStatus($this->t('Snippet supprimé.'));
    }
    else {
      $this->messenger()->addError($this->t('Snippet introuvable.'));
    }

    return new RedirectResponse(Url::fromRoute('devel_php_save.snippets')->toString());
  }
}
