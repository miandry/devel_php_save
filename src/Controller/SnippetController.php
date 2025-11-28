<?php

namespace Drupal\devel_php_save\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Link;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\devel_php_save\SnippetStorage;
use Drupal\Core\Datetime\DateFormatterInterface;

class SnippetController extends ControllerBase {

  protected $snippetStorage;
  protected $dateFormatter;

  // Injection des dépendances.
  public function __construct(SnippetStorage $snippet_storage, DateFormatterInterface $date_formatter) {
    $this->snippetStorage = $snippet_storage;
    $this->dateFormatter = $date_formatter;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('devel_php_save.snippet_storage'),
      $container->get('date.formatter')
    );
  }

  public function list() {
    $header = ['ID', 'Nom', 'Créé le', 'Actions'];
    $rows = [];

    $result = $this->snippetStorage->loadAllSnippets();

    foreach ($result as $row) {
      $load_url = Url::fromUserInput('/devel/php', ['query' => ['snippet_id' => $row->id]]);
      // Utilisation du formulaire de confirmation pour la suppression.
      $delete_url = Url::fromRoute('devel_php_save.snippets.delete_form', ['id' => $row->id]);

      $rows[] = [
        $row->id,
        $row->label,
        // UX Improvement: Affichage du temps écoulé (ex: "il y a 5 minutes").
        $this->dateFormatter->formatTimeDiffSince($row->created),
        [
          'data' => [
            // UX Improvement: Utiliser le type de rendu 'operations' pour les liens d'action.
            '#type' => 'operations', 
            '#links' => [
              'load' => ['title' => $this->t('Charger & Exécuter'), 'url' => $load_url],
              'delete' => ['title' => $this->t('Supprimer'), 'url' => $delete_url],
            ],
          ],
        ],
      ];
    }

    // UX Improvement: Ajout d'un lien 'Créer' en haut de la liste.
    $build['add_link'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['clearfix', 'devel-php-save-add-link']],
      'link' => Link::fromTextAndUrl($this->t('Créer un nouveau snippet'), Url::fromUserInput('/devel/php'))->toRenderable(),
    ];

    $build['table'] = [
      '#type' => 'table',
      '#header' => $header,
      '#rows' => $rows,
      '#empty' => $this->t('Aucun snippet sauvegardé. Allez sur @devel_php_link pour en créer un.', [
        '@devel_php_link' => Link::fromTextAndUrl($this->t('la page Devel/PHP'), Url::fromUserInput('/devel/php'))->toString(),
      ]),
    ];
    
    return $build;
  }
}