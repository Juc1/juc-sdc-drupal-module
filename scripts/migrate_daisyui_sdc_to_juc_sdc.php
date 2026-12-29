<?php

/**
 * @file
 * Idempotent Drush migration script: sdc.daisyui_sdc.* -> sdc.juc_sdc.*
 *
 * Usage (local DDEV):
 *   ddev drush scr web/modules/custom/juc_sdc/scripts/migrate_daisyui_sdc_to_juc_sdc.php
 *
 * Usage (remote):
 *   vendor/bin/drush scr web/modules/custom/juc_sdc/scripts/migrate_daisyui_sdc_to_juc_sdc.php
 */

$database = \Drupal::database();
$config_factory = \Drupal::configFactory();

// Build a lookup map of new juc_sdc component active versions so migrated
// component_tree items and canvas_page rows reference the current version hash.
$active_versions = [];
foreach ($config_factory->listAll('canvas.component.sdc.juc_sdc.') as $cfg_name) {
  $component_id = substr($cfg_name, strlen('canvas.component.'));
  $version = $config_factory->get($cfg_name)->get('active_version');
  if ($version) {
    $active_versions[$component_id] = $version;
  }
}

// 1. Migrate canvas_page__components and canvas_page_revision__components.
foreach (['canvas_page__components', 'canvas_page_revision__components'] as $table) {
  $rows = $database->select($table, 't')
    ->fields('t', ['entity_id', 'revision_id', 'delta', 'components_component_id'])
    ->condition('components_component_id', 'sdc.daisyui_sdc.%', 'LIKE')
    ->execute()
    ->fetchAll();

  $updated = 0;
  foreach ($rows as $row) {
    $new_id = str_replace('sdc.daisyui_sdc.', 'sdc.juc_sdc.', $row->components_component_id);
    $fields = ['components_component_id' => $new_id];
    if (isset($active_versions[$new_id])) {
      $fields['components_component_version'] = $active_versions[$new_id];
    }

    $database->update($table)
      ->fields($fields)
      ->condition('entity_id', $row->entity_id)
      ->condition('revision_id', $row->revision_id)
      ->condition('delta', $row->delta)
      ->execute();
    $updated++;
  }
  echo "Updated {$updated} rows in {$table}.\n";
}

// 2. Recursively replace sdc.daisyui_sdc.* references in Canvas config entities
// (canvas.content_template.* and canvas.folder.*).
$replace_recursive = function (&$value) use (&$replace_recursive, $active_versions): bool {
  $changed = FALSE;
  if (is_array($value)) {
    // Update component_version alongside component_id if present in a tree item.
    if (isset($value['component_id']) && is_string($value['component_id']) && str_starts_with($value['component_id'], 'sdc.daisyui_sdc.')) {
      $new_id = str_replace('sdc.daisyui_sdc.', 'sdc.juc_sdc.', $value['component_id']);
      $value['component_id'] = $new_id;
      if (isset($active_versions[$new_id])) {
        $value['component_version'] = $active_versions[$new_id];
      }
      $changed = TRUE;
    }
    foreach ($value as &$child) {
      if ($replace_recursive($child)) {
        $changed = TRUE;
      }
    }
  }
  elseif (is_string($value) && str_contains($value, 'sdc.daisyui_sdc.')) {
    $value = str_replace('sdc.daisyui_sdc.', 'sdc.juc_sdc.', $value);
    $changed = TRUE;
  }
  return $changed;
};

foreach (['canvas.content_template.', 'canvas.folder.'] as $prefix) {
  foreach ($config_factory->listAll($prefix) as $cfg_name) {
    $config = $config_factory->getEditable($cfg_name);
    $data = $config->getRawData();
    if ($replace_recursive($data)) {
      $config->setData($data)->save();
      echo "Updated config: {$cfg_name}\n";
    }
  }
}

// 3. Flush caches so Canvas & entity storage reflect the updated component IDs.
drupal_flush_all_caches();
echo "Migration complete and caches flushed.\n";
