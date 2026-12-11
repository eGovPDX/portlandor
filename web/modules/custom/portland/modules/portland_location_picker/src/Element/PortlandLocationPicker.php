<?php

namespace Drupal\portland_location_picker\Element;

use Drupal\Core\Form\FormStateInterface;
use Drupal\webform\Element\WebformCompositeBase;

/**
 * Provides a 'portland_location_picker'.
 *
 * Webform composites contain a group of sub-elements.
 *
 *
 * IMPORTANT:
 * Webform composite can not contain multiple value elements (i.e. checkboxes)
 * or composites (i.e. webform_address)
 *
 * @FormElement("portland_location_picker")
 *
 * @see \Drupal\webform\Element\WebformCompositeBase
 * @see \Drupal\portland_location_picker\Element\PortlandLocationPicker
 */
class PortlandLocationPicker extends WebformCompositeBase {

  /**
   * {@inheritdoc}
   * //NOTE: custom elements must have a #title attribute. if a value is not set here, it must be set
   * //in the field config. if not, an error is thrown when trying to add an email handler.
   *
   * How to programmatically set field conditions: https://www.drupal.org/docs/drupal-apis/form-api/conditional-form-fields
   */
  public static function getCompositeElements(array $element) {
    // Return only the sub-elements, the way Webform's own composites do. This used to add them to $element and
    // return the lot, so the list also carried the parent's own properties ('#type', '#title', ...). Webform 6.3.2
    // walks the list when a link prefills the element and expects every entry to be an element, so any link with
    // ?field[sub_element]=value ended in a TypeError (HTTP 500).
    $elements = [];

    $elements['location_search'] = [
      '#type' => 'textfield',
      '#title' => t('Location search'),
      '#id' => 'location_search',
      '#attributes' => ['class' => ['location-picker-address'], 'autocomplete' => 'off'],
      '#description' => t('Search for an address, cross streets, park, or community center. Or use the map to pick a location.'),
      '#description_display' => 'before',
    ];
    $elements['precision_text'] = [
      '#type' => 'markup',
      '#title' => t('Precision guidance'),
      '#title_display' => 'invisible',
      '#markup' => '<div class="alert alert--info next-steps visually-hidden precision_text" aria-hidden="true" id="precision_text">' . t('<strong>IMPORTANT:</strong> To help us provide better service, please click, tap, or drag the marker to the precise location on the map.') . '</div>',
    ];
    $elements['location_map'] = [
      '#type' => 'markup',
      '#title' => t('Location map'),
      '#title_display' => 'invisible',
      '#id' => 'location_map',
      '#description' => '',
      '#markup' => '<div id="location_map_container" class="location-map"></div><div class="loader-container" role="status" aria-live="polite"><div class="loader"></div></div>',
    ];
    $elements['suggestions_modal'] = [
      '#type' => 'markup',
      '#title' => t('Suggestions modal'),
      '#title_display' => 'invisible',
      '#markup' => '<div id="suggestions_modal" class="visually-hidden"></div>',
    ];
    $elements['status_modal'] = [
      '#type' => 'markup',
      '#title' => t('Status modal'),
      '#title_display' => 'invisible',
      '#markup' => '<div id="status_modal" class="visually-hidden"></div>',
    ];
    $elements['location_address'] = [
      '#type' => 'hidden',
      '#title' => t('Location address'),
      '#attributes' => ['class' => ['location-picker-address'], 'autocomplete' => 'off', 'id' => 'location_address']
    ];
    $elements['location_types'] = [
      '#type' => 'hidden',
      '#title' => t('Location types'),
      '#attributes' => ['id' => 'location_types'],
    ];
    $elements['location_type_taxlot'] = [
      '#type' => 'hidden',
      '#title' => 'Taxlot',
      '#attributes' => ['id' => 'location_type_taxlot'],
    ];
    $elements['location_taxlot_id'] = [
      '#type' => 'hidden',
      '#title' => 'Taxlot ID',
      '#attributes' => ['id' => 'location_taxlot_id'],
    ];
    $elements['location_type_park'] = [
      '#type' => 'hidden',
      '#title' => 'Park',
      '#attributes' => ['id' => 'location_type_park'],
    ];
    $elements['location_type_waterbody'] = [
      '#type' => 'hidden',
      '#title' => 'Waterbody',
      '#attributes' => ['id' => 'location_type_waterbody'],
    ];
    $elements['location_type_trail'] = [
      '#type' => 'hidden',
      '#title' => 'Trail',
      '#attributes' => ['id' => 'location_type_trail'],
    ];
    $elements['location_type_stream'] = [
      '#type' => 'hidden',
      '#title' => 'Stream',
      '#attributes' => ['id' => 'location_type_stream'],
    ];
    $elements['location_type_street'] = [
      '#type' => 'hidden',
      '#title' => 'Street',
      '#attributes' => ['id' => 'location_type_street'],
    ];
    $elements['location_type_row'] = [
      '#type' => 'hidden',
      '#title' => 'ROW',
      '#attributes' => ['id' => 'location_type_row'],
    ];

    $location_required_error = t("Location is required. Please select a location by searching or use the map to pick a location.");
    $primaryLayerBehavior = array_key_exists('#primary_layer_behavior', $element) ? $element['#primary_layer_behavior'] : "";
    $primaryLayerType = array_key_exists('#primary_layer_type', $element) ? $element['#primary_layer_type'] : "";

    if ($primaryLayerBehavior == "selection-only" && $primaryLayerType == "assets") {
      $location_required_error = t("Please select an asset on the map that you'd like to report. You may need to zoom in to see asset markers, or there may not be any reportable assets within view.");
    }

    $elements['location_lat'] = [
      '#type' => 'hidden',
      '#title' => t('Location'),
      '#title_display' => 'invisible',
      '#attributes' => ['class' => ['location-lat'], 'id' => 'location_lat'],
      '#required_error' => $location_required_error,
    ];
    // we're using "lng" everywhere else since that's what Leaflet uses, but this field is already
    // referenced in too many config files from webform handlers, so this is the one place it will
    // remain "lon"...
    $elements['location_lon'] = [
      '#type' => 'hidden',
      '#title' => t('Longitude'),
      '#title_display' => 'invisible',
      '#attributes' => ['class' => ['location-lng'], 'id' => 'location_lon'],
    ];
    $elements['location_x'] = [
      '#type' => 'hidden',
      '#title' => t('Web Mercator x coordinate'),
      '#title_display' => 'invisible',
      '#attributes' => ['class' => ['location-x'], 'id' => 'location_x'],
    ];
    $elements['location_y'] = [
      '#type' => 'hidden',
      '#title' => t('Web Mercator y coordinate'),
      '#title_display' => 'invisible',
      '#attributes' => ['class' => ['location-y'], 'id' => 'location_y'],
    ];
    $elements['place_name'] = [
      '#type' => 'textfield',
      '#id' => 'place_name',
      '#title' => t('Location name'),
      '#attributes' => ['class' => ['place-name'], 'autocomplete' => 'off'],
      '#description' => t('If this location has a name, such as a business or public building, please enter it here.'),
      '#description_display' => 'before',
    ];
    $elements['location_details'] = [
      '#type' => 'textarea',
      '#id' => 'location_details',
      '#title' => t('Location details'),
      '#maxlength' => 400,
      '#counter_type' => 'character',
      '#counter_maximum' => 400,
      '#attributes' => ['class' => ['location-details'], 'autocomplete' => 'off'],
      '#description' => t('Please provide any other details that might help us locate the site you are reporting.'),
      '#description_display' => 'before',
    ];
    $elements['location_attributes'] = [
      '#type' => 'hidden',
      '#title' => t('Location attributes'),
      '#attributes' => ['class' => ['location-attributes'], 'id' => 'location_attributes'],
    ];
    $elements['location_asset_id'] = [
      '#type' => 'hidden',
      '#title' => t('Asset ID'),
      '#attributes' => ['class' => ['location-asset-id'], 'id' => 'location_asset_id'],
    ];
    $elements['location_region_id'] = [
      '#type' => 'hidden',
      '#title' => t('Region ID'),
      '#attributes' => ['class' => ['location-region-id'], 'id' => 'location_region_id'],
    ];
    $elements['location_municipality_name'] = [
      '#type' => 'hidden',
      '#title' => t('Municipality name'),
      '#attributes' => ['class' => ['location-municipality-name'], 'id' => 'location_municipality_name'],
    ];
    $elements['location_zipcode'] = [
      '#type' => 'hidden',
      '#title' => t('Zipcode'),
      '#attributes' => [ 'id' => 'location_zipcode']
    ];

    return $elements;
  }
}
