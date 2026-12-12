<?php

declare(strict_types=1);

namespace MasterRO\MailViewer\Services;

use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;

class AttachmentsParser
{
    public function parse(Email $message): array
    {
        return collect($message->getAttachments())
            ->map(static fn(DataPart $attachment) => [
                'filename' => $attachment->getFilename(),
                'name' => $attachment->getName(),
                'mediaType' => $attachment->getMediaType(),
                'subtype' => $attachment->getMediaSubtype(),
                // Symfony Mime 8 picks the transfer encoding lazily, so the private
                // property can be null. Prepared headers always hold the real value.
                'encoding' => $attachment->getPreparedHeaders()->getHeaderBody('Content-Transfer-Encoding'),
            ])
            ->values()
            ->toArray();
    }
}
