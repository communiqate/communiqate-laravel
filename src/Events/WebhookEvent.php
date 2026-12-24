<?php

declare(strict_types=1);

namespace CommuniQate\Laravel\Events;

use CommuniQate\Workspaces\Webhooks\WebhookDelivery;
use CommuniQate\Workspaces\Webhooks\WebhookEvent as EventType;

abstract readonly class WebhookEvent
{
    public function __construct(public WebhookDelivery $delivery) {}

    /** Null for an event this package has no class for; listen to the SDK's WebhookDelivery for those. */
    public static function fromDelivery(WebhookDelivery $delivery): ?self
    {
        return match ($delivery->event) {
            EventType::MessagesInbound => new MessageInbound($delivery),
            EventType::MessagesOutbound => new MessageOutbound($delivery),
            EventType::MessagesStatusUpdated => new MessageStatusUpdated($delivery),
            EventType::TemplatesCreated => new TemplateCreated($delivery),
            EventType::TemplatesStatusChanged => new TemplateStatusChanged($delivery),
            EventType::TemplatesCategoryChanged => new TemplateCategoryChanged($delivery),
            EventType::TemplatesDeleted => new TemplateDeleted($delivery),
            EventType::FormSubmissionStarted => new FormSubmissionStarted($delivery),
            EventType::FormSubmissionCompleted => new FormSubmissionCompleted($delivery),
            EventType::ContactsCreated => new ContactCreated($delivery),
            EventType::ContactsDeleted => new ContactDeleted($delivery),
            EventType::ContactsMerged => new ContactsMerged($delivery),
            EventType::ConversationsClosed => new ConversationClosed($delivery),
            EventType::ConversationsReopened => new ConversationReopened($delivery),
            EventType::ConversationsAssigned => new ConversationAssigned($delivery),
            EventType::ConversationsLabelsChanged => new ConversationLabelsChanged($delivery),
            default => null,
        };
    }
}
