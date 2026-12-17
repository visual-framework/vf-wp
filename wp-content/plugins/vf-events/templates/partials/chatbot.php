<?php
$chatbot_event_post_id = !empty($post->post_parent) ? $post->post_parent : get_the_ID();
$chatbot_title = get_the_title($chatbot_event_post_id);
$chatbot_event_type = get_field('vf_event_event_type', $chatbot_event_post_id);
$chatbot_embo_event_name = get_field('vf_event_embo_subtype', $chatbot_event_post_id);
$chatbot_displayed = get_field('vf_event_displayed', $chatbot_event_post_id);
$chatbot_start_date = get_field('vf_event_start_date', $chatbot_event_post_id);
$chatbot_end_date = get_field('vf_event_end_date', $chatbot_event_post_id);
$chatbot_location = get_field('vf_event_location', $chatbot_event_post_id);
$chatbot_other_location = get_field('vf_event_other_location', $chatbot_event_post_id);
$chatbot_hero_image = get_field('vf_event_hero', $chatbot_event_post_id);
$chatbot_default_hero_image = 'https://www.embl.org/files/wp-content/uploads/chatbot-default-hero.png';
$chatbot_event_id = get_post_field('post_name', $chatbot_event_post_id);
$chatbot_plugin_base_url = plugin_dir_url(dirname(dirname(dirname(__FILE__))) . '/vf-events.php');
$chatbot_asset_base = untrailingslashit(get_theme_file_uri('assets/assets/vf-chatbot/assets'));
$chatbot_qa_data_url = $chatbot_plugin_base_url . 'assets/qa.json';
$chatbot_routes_url = class_exists('VF_Events')
  ? VF_Events::get_chatbot_routes_url()
  : rest_url('vf-events/v1/chatbot-routes');
$chatbot_event_type_value = '';
$chatbot_event_type_label = '';
$chatbot_event_date_label = '';
$chatbot_event_location_label = '';

if (is_array($chatbot_hero_image) && !empty($chatbot_hero_image['ID'])) {
  $chatbot_hero_image = wp_get_attachment_url($chatbot_hero_image['ID'], 'medium', false, array(
    'loading'  => 'lazy',
    'itemprop' => 'image',
  ));
}

if (empty($chatbot_hero_image)) {
  $chatbot_hero_image = $chatbot_default_hero_image;
}

if (is_array($chatbot_event_type)) {
  if (!empty($chatbot_event_type['value'])) {
    $chatbot_event_type_value = $chatbot_event_type['value'];
  } elseif (!empty($chatbot_event_type['label'])) {
    $chatbot_event_type_value = sanitize_title($chatbot_event_type['label']);
  }

  if (!empty($chatbot_event_type['label'])) {
    $chatbot_event_type_label = $chatbot_event_type['label'];
  }
} elseif (is_string($chatbot_event_type)) {
  $chatbot_event_type_value = $chatbot_event_type;
  $chatbot_event_type_label = $chatbot_event_type;
}

if (!empty($chatbot_displayed)) {
  $chatbot_event_type_label = $chatbot_displayed;
} elseif (is_array($chatbot_embo_event_name) && !empty($chatbot_embo_event_name['label'])) {
  $chatbot_event_type_label = $chatbot_embo_event_name['label'];
}

if (!empty($chatbot_start_date)) {
  $chatbot_start = DateTime::createFromFormat('j M Y', $chatbot_start_date);
  $chatbot_end = !empty($chatbot_end_date)
    ? DateTime::createFromFormat('j M Y', $chatbot_end_date)
    : false;

  if ($chatbot_start instanceof DateTime) {
    if ($chatbot_end instanceof DateTime) {
      if ($chatbot_start->format('M') === $chatbot_end->format('M')) {
        $chatbot_event_date_label = $chatbot_start->format('j') . ' – ' . $chatbot_end->format('j M Y');
      } else {
        $chatbot_event_date_label = $chatbot_start->format('j M') . ' – ' . $chatbot_end->format('j M Y');
      }
    } else {
      $chatbot_event_date_label = $chatbot_start->format('j M Y');
    }
  }
}

if (!empty($chatbot_other_location)) {
  $chatbot_event_location_label = $chatbot_other_location;
} elseif (!empty($chatbot_location)) {
  $chatbot_event_location_label = is_array($chatbot_location)
    ? implode(' and ', $chatbot_location)
    : $chatbot_location;
}
?>
<div class="vf-chatbot" data-vf-js-chatbot data-event-id="<?php echo esc_attr($chatbot_event_id); ?>" data-event-type="<?php echo esc_attr(strtolower($chatbot_event_type_value)); ?>">
  <button class="vf-chatbot-fab" aria-label="Open chat" data-vf-js-chatbot-fab type="button">
    <svg class="vf-chatbot-fab__icon vf-chatbot-fab__icon--chat" width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
      <g clip-path="url(#vf-chatbot-fab-clip)">
        <path d="M4.23995 24.0191L4.25995 17.5491H2.85995C1.28995 17.5491 0.00994589 16.2691 0.00994589 14.6991V3.75906C-5.41061e-05 2.18906 1.27995 0.909058 2.84995 0.909058H21.1399C22.7099 0.909058 23.9899 2.18906 23.9899 3.75906V14.6891C23.9899 16.2591 22.7099 17.5391 21.1399 17.5391H10.7399L4.22995 24.0091L4.23995 24.0191ZM2.84995 1.97906C1.86995 1.97906 1.06995 2.77906 1.06995 3.75906V14.6891C1.06995 15.6691 1.86995 16.4691 2.84995 16.4691H5.32995V21.4191L10.2999 16.4691H21.1499C22.1299 16.4691 22.9299 15.6691 22.9299 14.6891V3.75906C22.9299 2.77906 22.1299 1.97906 21.1499 1.97906H2.84995Z" fill="white"/>
        <path d="M18.27 7.06906C18.76 7.55906 21.93 8.41906 21.93 8.41906C21.93 8.41906 18.75 9.28906 18.27 9.76906C17.79 10.2491 16.92 13.4291 16.92 13.4291C16.92 13.4291 16.04 10.2391 15.57 9.76906C15.1 9.29906 11.91 8.41906 11.91 8.41906C11.91 8.41906 15.02 7.61906 15.57 7.06906C16.12 6.51906 16.92 3.40906 16.92 3.40906C16.92 3.40906 17.78 6.57906 18.27 7.06906Z" fill="white"/>
      </g>
      <defs>
        <clipPath id="vf-chatbot-fab-clip">
          <rect width="24" height="23.11" fill="white" transform="translate(0 0.909058)"/>
        </clipPath>
      </defs>
    </svg>
  </button>

  <div class="vf-content vf-chatbot-modal-container vf-chatbot-modal-container--inactive" role="dialog" aria-label="EMBL Events Assistant chatbot" data-vf-js-chatbot-modal-container>
    <div role="region" aria-label="Chatbot header" class="vf-chatbot-modal__header">
      <div role="region" aria-label="Chatbot title" class="vf-chatbot-modal__header-left">
        <div class="vf-chatbot-selector" data-vf-js-events-chatbot-selector data-routes-path="<?php echo esc_url($chatbot_routes_url); ?>" data-empty-label="Select other event" data-selected-route-id="<?php echo esc_attr($chatbot_event_id); ?>">
          <button class="vf-chatbot-selector__title" data-vf-js-selector-toggle type="button">
            <img src="<?php echo esc_url($chatbot_asset_base . '/vf-chatbot--icon-24x24-dark-green.svg'); ?>" alt="EMBL Events Assistant">
            <div class="vf-chatbot-selector__title-content vf-u-margin__left--200">
              <span class="vf-chatbot-selector__main-text">EMBL Events Assistant</span>
              <span class="vf-chatbot-selector__title-text">Select other event</span>
            </div>
            <span class="vf-chatbot-selector__chevron">
              <svg width="32" height="31" viewBox="0 0 32 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#chatbot-selector-chevron)">
                  <path d="M15.999 19.0975C15.7378 19.098 15.479 19.0468 15.2377 18.9468C14.9963 18.8469 14.7771 18.7001 14.5926 18.5151L8.32863 11.9279C8.21951 11.8137 8.13399 11.6791 8.07698 11.5318C8.01998 11.3845 7.99261 11.2274 7.99645 11.0695C8.00028 10.9116 8.03525 10.756 8.09934 10.6117C8.16342 10.4673 8.25537 10.337 8.36992 10.2283C8.48446 10.1195 8.61934 10.0344 8.76683 9.97791C8.91432 9.92139 9.07152 9.89454 9.2294 9.89889C9.38729 9.90325 9.54277 9.93872 9.68692 10.0033C9.83107 10.0678 9.96106 10.1602 10.0694 10.2751L15.7094 16.2143C15.7467 16.2537 15.7916 16.2851 15.8414 16.3066C15.8912 16.3281 15.9448 16.3391 15.999 16.3391C16.0533 16.3391 16.1069 16.3281 16.1567 16.3066C16.2065 16.2851 16.2514 16.2537 16.2886 16.2143L21.9286 10.2751C22.037 10.1602 22.167 10.0678 22.3112 10.0033C22.4553 9.93872 22.6108 9.90325 22.7687 9.89889C22.9266 9.89454 23.0838 9.92139 23.2312 9.97791C23.3787 10.0344 23.5136 10.1195 23.6282 10.2283C23.7427 10.337 23.8347 10.4673 23.8987 10.6117C23.9628 10.756 23.9978 10.9116 24.0016 11.0695C24.0055 11.2274 23.9781 11.3845 23.9211 11.5318C23.8641 11.6791 23.7786 11.8137 23.6694 11.9279L17.439 18.4991C17.2503 18.6888 17.0259 18.8394 16.7788 18.9421C16.5316 19.0448 16.2667 19.0976 15.999 19.0975Z" fill="#707372"/>
                </g>
                <defs>
                  <clipPath id="chatbot-selector-chevron">
                    <rect width="16" height="16" fill="white" transform="translate(8 6.5)"/>
                  </clipPath>
                </defs>
              </svg>
            </span>
          </button>
          <div class="vf-chatbot-selector__dropdown" data-vf-js-selector-dropdown>
            <div class="vf-chatbot-selector__search">
              <label class="vf-u-sr-only" id="vf-chatbot-selector-search-label" for="vf-chatbot-selector-search">Type to search</label>
              <input type="text" id="vf-chatbot-selector-search" aria-labelledby="vf-chatbot-selector-search-label" placeholder="Search events..." data-vf-js-selector-search>
            </div>
            <ul class="vf-chatbot-selector__list" data-vf-js-chatbot-selector-list></ul>
          </div>
        </div>
      </div>
      <div class="vf-chatbot-modal__header-right">
        <button class="vf-chatbot-modal__minimize" aria-label="Minimize chatbot" data-vf-js-chatbot-modal-minimize type="button">
          <img src="<?php echo esc_url($chatbot_asset_base . '/vf-chatbot--icon-minimize.svg'); ?>" alt="Minimize chatbot">
        </button>
        <button class="vf-chatbot-modal__close" aria-label="Close chatbot" data-vf-js-chatbot-modal-close type="button">
          <img src="<?php echo esc_url($chatbot_asset_base . '/vf-chatbot--icon-close.svg'); ?>" alt="Close chatbot">
        </button>
      </div>
    </div>

    <div class="vf-chatbot-modal | vf-u-background-color-ui--grey--light" data-vf-js-chatbot-modal>
        <div class="vf-events-chatbot-modal__body">
                  <div
            id="eventInfo"
            class="vf-events-chatbot-event-hero"
            <?php if (!empty($chatbot_hero_image)) { ?>
             style="background: url('<?php echo esc_url($chatbot_hero_image); ?>') no-repeat 73% 46%; background-size: auto; margin: 0.5rem 0.5rem 2rem; border-radius: 2px;"
            <?php } ?>
          >
            <div class="vf-events-chatbot-event-card">
          <div class="vf-events-chatbot-event-summary">
              <?php if (!empty($chatbot_event_date_label)) { ?>
                <p class="vf-badge vf-badge--primary customBadgePurple vf-events-chatbot-badge" data-vf-js-chatbot-event-date><?php echo esc_html($chatbot_event_date_label); ?></p>
              <?php } ?>
              <?php if (!empty($chatbot_event_location_label)) { ?>
                <p class="vf-badge vf-badge--primary customBadgePurple vf-events-chatbot-badge" data-vf-js-chatbot-event-location><?php echo esc_html($chatbot_event_location_label); ?></p>
              <?php } ?>
              <?php if (!empty($chatbot_event_type_label)) { ?>
                <p class="vf-badge vf-badge--primary customBadgePurple vf-events-chatbot-badge" data-vf-js-chatbot-event-type><?php echo esc_html($chatbot_event_type_label); ?></p>
              <?php } ?>
              <?php if (!empty($chatbot_title)) { ?>
                <h3 class="event-card-title" data-vf-js-chatbot-event-title><?php echo esc_html($chatbot_title); ?></h3>
              <?php } ?>
            </div>
                <div class="vf-chatbot-welcome__content">
<div class="infoWrapper">
            <div class="vf-events-chatbot-welcome__header">
              <div class="vf-chatbot-welcome__logo">
                <img src="<?php echo esc_url($chatbot_asset_base . '/vf-chatbot--icon-32x32-dark-green.svg'); ?>" alt="AI Assistant">
              </div>
              <h1 class="vf-chatbot-welcome__title">EMBL Events Assistant</h1>
            </div>
            <div class="vf-chatbot-welcome__message">
              <p style="font-size: 16px; font-weight: 500; margin-bottom: 0.5rem;">How can I help with your event today? </p>
              <p style="font-size: 16px; margin-bottom: 0;">Ask me about registration, abstract submission, or other event-related questions.</p>
            </div>
 </div>
          </div>

            </div>
          </div>
      <div class="vf-chatbot-modal__content" data-vf-js-chatbot-modal-content>
        <div
          role="region"
          aria-label="Chatbot welcome screen"
          class="vf-chatbot-welcome"
          data-vf-js-chatbot-welcome
          data-max-questions="4"
          data-enable-qa-data-loading="true"
          data-enable-predefined-qa="true"
          data-enable-fallback-responses="true"
          data-qa-data-url="<?php echo esc_url($chatbot_qa_data_url); ?>"
        >


          <div class="vf-chatbot-welcome__suggestions">
            <p class="vf-chatbot-welcome__suggestions-title vf-u-margin__bottom--200">Try asking me:</p>
            <div class="vf-chatbot-welcome__suggestions-grid" data-vf-js-chatbot-welcome-suggestions-grid></div>
          </div>
          <template id="welcome-suggestion-template">
            <div class="vf-chatbot-action-prompt">
              <a href="#" class="vf-chatbot-action-prompt__link" role="button"></a>
            </div>
          </template>
        </div>

        <div role="region" aria-label="Chat messages" class="vf-chatbot-modal__messages vf-u-margin__bottom--400" data-vf-js-chatbot-modal-messages data-auto-scroll="true"></div>

        </div>
</div>
      <div role="region" aria-label="Disclaimer banner" class="vf-chatbot-modal__disclaimer" data-vf-js-chatbot-modal-disclaimer>
        <div class="vf-banner vf-banner--alert vf-banner--info">
          <div class="vf-banner__content">
            <p class="vf-banner__text">Disclaimer: This chatbot is designed to assist you with general information and basic inquiries. Review generated content for accuracy.</p>
            <button role="button" aria-label="Close notification banner" class="vf-button vf-button--icon vf-button--dismiss | vf-banner__button" type="button">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <title>Dismiss banner</title>
                <path d="M14.3,12.179a.25.25,0,0,1,0-.354l9.263-9.262A1.5,1.5,0,0,0,21.439.442L12.177,9.7a.25.25,0,0,1-.354,0L2.561.442A1.5,1.5,0,0,0,.439,2.563L9.7,11.825a.25.25,0,0,1,0,.354L.439,21.442a1.5,1.5,0,0,0,2.122,2.121L11.823,14.3a.25.25,0,0,1,.354,0l9.262,9.263a1.5,1.5,0,0,0,2.122-2.121Z"/>
              </svg>
            </button>
          </div>
        </div>
      </div>
      <div role="region" aria-label="Chat message input" class="vf-chatbot-modal__input-container">
        <div class="vf-chatbot-modal__input-wrapper">
          <label class="vf-u-sr-only" id="vf-chatbot-modal-input-label" for="vf-chatbot-modal-input">Ask me</label>
          <textarea id="vf-chatbot-modal-input" aria-labelledby="vf-chatbot-modal-input-label" class="vf-chatbot-modal__input vf-form__textarea vf-u-padding__left--400" placeholder="Ask about this event ..." rows="1" data-vf-js-chatbot-modal-input></textarea>
          <button class="vf-chatbot-modal__send-button" aria-label="Send message" data-vf-js-chatbot-modal-send type="button">
            <img src="<?php echo esc_url($chatbot_asset_base . '/vf-chatbot--icon-send.svg'); ?>" alt="Send">
          </button>
        </div>

        <div role="region" aria-label="Chatbot footnote" class="vf-chatbot-modal__footnote vf-u-margin__top--200 vf-u-margin__bottom--200" data-vf-js-chatbot-modal-footnote>
          Review AI generated content for accuracy.
        </div>
      </div>

      <div class="vf-chatbot-dialog" data-vf-js-chatbot-dialog>
        <div class="vf-chatbot-dialog__content">
          <div class="vf-chatbot-dialog__header vf-u-margin__bottom--400">
            <h2 class="vf-chatbot-dialog__title">Close chat and delete conversation?</h2>
            <button class="vf-chatbot-dialog__close" data-vf-js-dialog-close aria-label="Close dialog" type="button">
              <svg width="24" height="24" viewBox="0 0 24 24">
                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
              </svg>
            </button>
          </div>

          <div class="vf-chatbot-dialog__body vf-u-margin__bottom--800">
            <p class="vf-text vf-text-body--3">Are you sure you want to close the chat? Your current conversation history will be permanently deleted.</p>
          </div>

          <div class="vf-chatbot-dialog__actions">
            <button class="vf-chatbot-dialog__button vf-chatbot-dialog__button--outline" data-vf-js-dialog-cancel type="button">
              Keep chat open
            </button>
            <button class="vf-chatbot-dialog__button vf-chatbot-dialog__button--primary" data-vf-js-dialog-confirm type="button">
              Close and delete
            </button>
          </div>
        </div>
      </div>

      <template id="feedback-positive-template">
        <div class="vf-chatbot-feedback__form vf-u-margin__top--400">
          <div class="vf-chatbot-feedback__form-content vf-u-padding--400">
            <div class="vf-chatbot-feedback__form-content-header">
              <div class="vf-chatbot-feedback__title">Tell us more (optional)</div>
              <button role="button" class="vf-chatbot-feedback__form-close vf-button vf-button--icon vf-button--dismiss | vf-banner__button" type="button" aria-label="Close feedback form" data-vf-js-feedback-form-close>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <title>Dismiss banner</title>
                  <path d="M14.3,12.179a.25.25,0,0,1,0-.354l9.263-9.262A1.5,1.5,0,0,0,21.439.442L12.177,9.7a.25.25,0,0,1-.354,0L2.561.442A1.5,1.5,0,0,0,.439,2.563L9.7,11.825a.25.25,0,0,1,0,.354L.439,21.442a1.5,1.5,0,0,0,2.122,2.121L11.823,14.3a.25.25,0,0,1,.354,0l9.262,9.263a1.5,1.5,0,0,0,2.122-2.121Z"/>
                </svg>
              </button>
            </div>
            <div class="vf-chatbot-feedback__options">
              <button class="vf-chatbot-feedback__option" data-feedback-option="accurate" type="button">Accurate answer</button>
              <button class="vf-chatbot-feedback__option" data-feedback-option="easy" type="button">Easy to understand</button>
              <button class="vf-chatbot-feedback__option" data-feedback-option="formatted" type="button">Well formatted</button>
              <button class="vf-chatbot-feedback__option" data-feedback-option="helpful" type="button">Helpful</button>
            </div>
            <label id="vf-chatbot-feedback-comment-title-positive" for="vf-chatbot-feedback-comment-positive" class="vf-chatbot-feedback__comment-title">Comments</label>
            <textarea id="vf-chatbot-feedback-comment-positive" aria-labelledby="vf-chatbot-feedback-comment-title-positive" class="vf-chatbot-feedback__comment" rows="4"></textarea>
            <button type="submit" class="vf-chatbot-feedback__submit vf-u-padding--200" data-vf-js-feedback-submit>Submit</button>
          </div>
        </div>
      </template>

      <template id="feedback-negative-template">
        <div class="vf-chatbot-feedback__form vf-u-margin__top--400">
          <div class="vf-chatbot-feedback__form-content vf-u-padding--400">
            <div class="vf-chatbot-feedback__form-content-header">
              <div class="vf-chatbot-feedback__title">Tell us more (optional)</div>
              <button role="button" class="vf-chatbot-feedback__form-close vf-button vf-button--icon vf-button--dismiss | vf-banner__button" type="button" aria-label="Close feedback form" data-vf-js-feedback-form-close>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                  <title>Dismiss banner</title>
                  <path d="M14.3,12.179a.25.25,0,0,1,0-.354l9.263-9.262A1.5,1.5,0,0,0,21.439.442L12.177,9.7a.25.25,0,0,1-.354,0L2.561.442A1.5,1.5,0,0,0,.439,2.563L9.7,11.825a.25.25,0,0,1,0,.354L.439,21.442a1.5,1.5,0,0,0,2.122,2.121L11.823,14.3a.25.25,0,0,1,.354,0l9.262,9.263a1.5,1.5,0,0,0,2.122-2.121Z"/>
                </svg>
              </button>
            </div>
            <div class="vf-chatbot-feedback__options">
              <button class="vf-chatbot-feedback__option" data-feedback-option="inaccurate" type="button">Inaccurate answer</button>
              <button class="vf-chatbot-feedback__option" data-feedback-option="nocontext" type="button">Did not use context</button>
              <button class="vf-chatbot-feedback__option" data-feedback-option="poorformat" type="button">Poorly formatted</button>
              <button class="vf-chatbot-feedback__option" data-feedback-option="nothelpful" type="button">Not helpful</button>
            </div>
            <label id="vf-chatbot-feedback-comment-title-negative" for="vf-chatbot-feedback-comment-negative" class="vf-chatbot-feedback__comment-title">Comments</label>
            <textarea id="vf-chatbot-feedback-comment-negative" aria-labelledby="vf-chatbot-feedback-comment-title-negative" class="vf-chatbot-feedback__comment" rows="4"></textarea>
            <button type="submit" class="vf-chatbot-feedback__submit vf-u-padding--200" data-vf-js-feedback-submit>Submit</button>
          </div>
        </div>
      </template>

      <template id="user-message-template">
        <div class="vf-chatbot-message vf-chatbot-message--user vf-u-margin__top--400">
          <div class="vf-chatbot-message__avatar vf-u-margin__bottom--200">
            <span class="vf-chatbot-message__avatar-name">You</span>
            <img src="<?php echo esc_url($chatbot_asset_base . '/vf-chatbot--avatar-user.svg'); ?>" alt="Your avatar">
          </div>
          <div class="vf-chatbot-message__content vf-u-padding--200">
            <div class="vf-chatbot-message__content-prompt vf-u-padding__left--200 vf-u-padding__right--200">Hello!</div>
          </div>
        </div>
      </template>

      <template id="assistant-message-template">
        <div class="vf-chatbot-message vf-chatbot-message--assistant vf-u-margin__top--400">
          <div class="vf-chatbot-message__avatar vf-u-margin__bottom--200">
            <img src="<?php echo esc_url($chatbot_asset_base . '/vf-chatbot--icon-16x16-dark-green.svg'); ?>" alt="EMBL Events Assistant">
            <span class="vf-chatbot-message__avatar-name">EMBL Events Assistant</span>
          </div>
          <div class="vf-chatbot-message__content vf-u-padding--200">
            <div class="vf-chatbot-message__content-prompt vf-u-padding__left--200 vf-u-padding__right--200">How can I help you?</div>
          </div>
        </div>
        <div class="vf-chatbot-feedback vf-u-margin__top--200" data-vf-js-chatbot-feedback></div>
      </template>

      <template id="loading-indicator-template">
        <div class="vf-chatbot-message vf-chatbot-message--assistant vf-chatbot-message--loading vf-u-margin__top--400">
          <div class="vf-chatbot-message__avatar vf-u-margin__bottom--200">
            <img src="<?php echo esc_url($chatbot_asset_base . '/vf-chatbot--icon-16x16-dark-green.svg'); ?>" alt="EMBL Events Assistant">
            <span class="vf-chatbot-message__avatar-name">EMBL Events Assistant</span>
          </div>
          <div class="vf-chatbot-message__content vf-u-padding--200">
            <div class="vf-chatbot-message__content-loading-dots" aria-label="Loading" role="status">
              <span class="vf-chatbot-message__dot"></span>
              <span class="vf-chatbot-message__dot"></span>
              <span class="vf-chatbot-message__dot"></span>
            </div>
          </div>
        </div>
      </template>

      <template id="action-prompts-template">
        <div class="vf-chatbot-action-prompts vf-u-margin__top--400">
          <div class="vf-chatbot-action-prompts__list" data-vf-js-action-prompts-list></div>
        </div>
      </template>

      <template id="single-action-prompt-template">
        <div class="vf-chatbot-action-prompt">
          <a href="#" class="vf-chatbot-action-prompt__link" role="button"></a>
        </div>
      </template>
    </div>
  </div>
</div>

<script src="<?php echo esc_url($chatbot_plugin_base_url . 'assets/vf-events-chatbot.js'); ?>"></script>
<script>
  (function () {
    var assetBase = "<?php echo esc_js($chatbot_asset_base); ?>";
    var qaDataUrl = "<?php echo esc_js($chatbot_qa_data_url); ?>";

    window.vfEventChatbotConfig = {
      type: "modal",
      title: "EMBL Events Assistant",
      welcome_logo: true,
      welcome_message: "Ask about this event, event logistics, or related EMBL resources.",
      welcome_logo_alt: "EMBL Events Assistant",
      welcome_suggestions_title: "Try asking me:",
      input_placeholder: "Ask about this event",
      welcome_max_suggestions: 3,
      icons: {
        assistant_avatar: assetBase + "/vf-chatbot--icon-16x16-dark-green.svg",
        user_avatar: assetBase + "/vf-chatbot--avatar-user.svg",
        send_button: assetBase + "/vf-chatbot--icon-send.svg",
        main_logo_url: assetBase + "/vf-chatbot--icon-32x32-dark-green.svg",
        minimize: assetBase + "/vf-chatbot--icon-minimize.svg",
        close: assetBase + "/vf-chatbot--icon-close.svg"
      },
      api: {
        chat_endpoint: "https://tem2cno0ec.execute-api.eu-central-1.amazonaws.com/prod/message",
        feedback_endpoint: false,
        qa_data_url: qaDataUrl,
        headers: {
          "Content-Type": "application/json"
        },
        timeout: 15000
      },
      features: {
        enable_welcome: true,
        enable_feedback: true,
        enable_sources: false,
        enable_sources_custom_format: false,
        enable_welcome_suggestions: true,
        enable_typing_indicator: true,
        enable_disclaimer: true,
        enable_predefined_qa: true,
        enable_fallback_responses: true,
        enable_qa_data_loading: true,
        enable_instant_feedback: false
      },
      behavior: {
        auto_scroll: true,
        typing_delay: 800,
        show_scrollbar: false
      },
      handlers: {
        on_message_send: "vfEventsHandleChatbotMessageSend",
        on_suggestion_click: "vfEventsHandleChatbotSuggestionClick",
        on_fab_click: "vfEventsHandleChatbotFabClick",
        on_dialog_confirm: "vfEventsHandleChatbotDialogConfirm"
      },
      feedback_options: {
        positive: [
          { id: "accurate", label: "Accurate" },
          { id: "easy", label: "Easy to understand" },
          { id: "formatted", label: "Well formatted" }
        ],
        negative: [
          { id: "inaccurate", label: "Inaccurate answer" },
          { id: "nocontext", label: "Did not use context" },
          { id: "poorformat", label: "Poorly formatted" }
        ]
      },
      disclaimer: "Disclaimer: this chatbot provides general guidance and may make mistakes. We encourage you to double-check important information before making decisions or committing to any expenses.",
      footnote: "Review AI generated content for accuracy.",
      events_auto_welcome_message: '<p><strong>Hi! How can I help with your event today?</strong></p><p>Ask me about registration, abstract submission, or other event-related questions.</p>',
      enable_session_persistence: false,
      restore_minimized_state: false
    };

    window.config = window.vfEventChatbotConfig;
  })();
</script>
<style>
    .vf-chatbot-modal .vf-chatbot-welcome__content {
      display: none;
    min-height: 0;
    margin-bottom: 1rem;
    max-height: 18rem;
    /* overflow: hidden; */
    opacity: 1;
    transform: translateY(0);
    visibility: visible;
    transition: max-height 780ms cubic-bezier(0.22, 1, 0.36, 1), opacity 220ms ease, transform 220ms ease, margin-bottom 780ms cubic-bezier(0.22, 1, 0.36, 1), padding-top 780ms cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 0s;
}

    .vf-chatbot-modal-container,
    .vf-chatbot-modal,
    .vf-events-chatbot-modal__body,
    .vf-chatbot-modal__content,
    .vf-chatbot-modal__messages,
    .vf-chatbot-modal__messages-no-scrollbar,
    .vf-chatbot-welcome {
        overscroll-behavior: contain;
    }
    .vf-chatbot-modal {
        justify-content: flex-start;
        min-height: 0;
        overflow: hidden;
    }
    .vf-events-chatbot-modal__body {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        min-height: 0;
        overflow: hidden;
    }

    .vf-events-chatbot-event-hero {
        display: block;
        position: relative;
        transition: margin 720ms cubic-bezier(0.22, 1, 0.36, 1), background-size 720ms cubic-bezier(0.22, 1, 0.36, 1), background-position 720ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 720ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .vf-chatbot-welcome__content {
        position: relative;
        padding-top: 0.5rem;
        width: 100%;
    }
    .vf-events-chatbot-welcome__header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .vf-events-chatbot-welcome__header .vf-chatbot-welcome__logo {
        display: flex;
        align-items: center;
        flex: 0 0 auto;
    }
    .vf-events-chatbot-welcome__header .vf-chatbot-welcome__logo img {
        width: 1.25rem;
        height: 1.25rem;
        max-width: 100%;
        object-fit: contain;
    }
    .vf-events-chatbot-welcome__header .vf-chatbot-welcome__title {
        margin-bottom: 0;
        font-size: 26px;
    }
    .vf-chatbot-modal .vf-chatbot-welcome__content.vf-chatbot-welcome__content--faded {
        opacity: 0 !important;
        transform: translateY(-10px);
        pointer-events: none;
    }
    .vf-chatbot-modal .vf-chatbot-welcome__content.vf-chatbot-welcome__content--collapsed {
        min-height: 0 !important;
        max-height: 0 !important;
        margin-bottom: 0 !important;
        padding-top: 0 !important;
        overflow: hidden !important;
        visibility: hidden;
        pointer-events: none;
    }
    .vf-chatbot-modal__content {
        background: transparent;
        display: grid;
        flex: 1 1 auto;
        grid-template-rows: auto minmax(0, 1fr);
        min-height: 0;
        overflow: hidden;
    }
    .vf-chatbot-welcome {
        min-height: 0;
    }
    .vf-chatbot-modal__messages,
    .vf-chatbot-modal__messages-no-scrollbar {
        display: flex;
        flex-direction: column;
        min-height: 0;
        max-height: 100%;
        margin-bottom: 0 !important;
        overflow-y: auto;
        padding-bottom: 1rem;
    }
    .vf-chatbot-modal__disclaimer {
        flex: 0 0 auto;
    }
    .vf-events-chatbot-event-card {
        border-radius: 4px;
        position: relative;
        z-index: 1;
        display: flex;
        flex-wrap: wrap;
        align-content: flex-end;
        padding: 0.5rem 1rem;
         border: 1px solid #000 !important;
        background: linear-gradient(360deg, rgba(0, 0, 0, 0.7) 55%, rgba(0, 0, 0, 0) 100%);
        /* box-shadow: 0px 5px 15px 0px rgba(0, 0, 0, .4); */
        transition: padding 720ms cubic-bezier(0.22, 1, 0.36, 1), background 720ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 720ms cubic-bezier(0.22, 1, 0.36, 1);
    }
    .vf-events-chatbot-event-summary {
        width: 100%;
    }
    .vf-events-chatbot-badge {
        margin-right: 1rem;
        margin-bottom: 0.75rem;
        transform-origin: top left;
        transition: transform 720ms cubic-bezier(0.22, 1, 0.36, 1), margin 720ms cubic-bezier(0.22, 1, 0.36, 1), padding 720ms cubic-bezier(0.22, 1, 0.36, 1), font-size 720ms cubic-bezier(0.22, 1, 0.36, 1), line-height 720ms cubic-bezier(0.22, 1, 0.36, 1);
        max-height: 3rem;
        overflow: hidden;
    }
    [data-vf-js-chatbot-event-location] {
        display: none !important;
    }
    .vf-chatbot-message__content-prompt p, li {
        font-size: 16px !important;
    }
    .vf-chatbot-message__content-prompt h1, h2, h3 {
        font-size: 18px !important;
    }
    .vf-chatbot-message--auto-welcome .vf-chatbot-message__content-prompt p {
        font-size: 16px !important;
        line-height: 1.45;
    }
    .vf-chatbot-message--auto-welcome .vf-chatbot-message__content-prompt p:first-child {
        margin-top: 0.5rem;
    }
    .vf-chatbot-message--auto-welcome .vf-chatbot-message__content-prompt p:last-child {
        margin-bottom: 0.5rem;
    }

    .customBadgePurple {
    background-color: #007B53 !important;
    border: 0 !important;
    border-radius: 2px !important;
    color: #fff !important;
    font-weight: 500 !important;
    font-size: 11px !important;
    margin-bottom: 0;
}

.event-card-title {
  margin-bottom: 0;
    width: 100%;
    margin: 0.5rem 0 !important;
    font-size: 20px !important;
    font-weight: 600 !important;
    color: #fff !important;
    transition: font-size 720ms cubic-bezier(0.22, 1, 0.36, 1), margin 720ms cubic-bezier(0.22, 1, 0.36, 1), line-height 720ms cubic-bezier(0.22, 1, 0.36, 1);
}

.vf-chatbot-selector__item {
    transition: background-color 250ms ease;
}
.vf-chatbot-selector__item-date {
    color: #54585A;
    font-size: 13px;
    line-height: 1.35;
    margin-top: 0.25rem;
}
.vf-chatbot-selector__item:hover,
.vf-chatbot-selector__item:focus {
    background-color: #c7e2ffa8;
}
.vf-chatbot-selector__item--selected {
    background-color: #c7e2ff;
}
.vf-chatbot-selector__item--selected:hover,
.vf-chatbot-selector__item--selected:focus {
    background-color: #c7e2ffa8;
}
.vf-events-chatbot-event-hero--compact .vf-events-chatbot-event-card {
    padding-top: 0.75rem;
    padding-bottom: 0.75rem;
    background: linear-gradient(360deg, rgba(0, 0, 0, 0.72) 18%, rgba(0, 0, 0, 0.15) 100%);
    /* box-shadow: 0px 2px 8px 0px rgba(0, 0, 0, .35); */
}
.vf-events-chatbot-event-hero--compact {
    margin: 6px 6px 1rem 6px !important;
}
.vf-events-chatbot-event-hero--compact .vf-events-chatbot-badge {
    transform: scale(0.92);
    margin-top: 0;
    margin-right: 0.5rem;
    margin-bottom: 0.35rem;
    font-size: 10px !important;
    line-height: 1.1;
}
.vf-events-chatbot-event-hero--compact .event-card-title {
    margin: 0 !important;
    font-size: 15px !important;
    line-height: 1.3;
}

.infoWrapper {
  margin-top: 3rem;
    flex-direction: column;
    display: flex;
    gap: 0.5rem;
    border: 1px solid black;
    padding: 1rem 0.5rem;
    background-color: white;
    border-radius: 6px;
    align-items: center;
}

.vf-chatbot-action-prompt__link {
    color: #000 !important;
    border: 1px solid #000 !important;
}

.vf-chatbot-modal-container {
max-height: 750px;
}
.vf-chatbot-welcome__suggestions {
  display: none;
}
</style>
