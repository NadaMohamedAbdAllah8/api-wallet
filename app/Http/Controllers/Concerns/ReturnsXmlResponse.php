<?php

namespace App\Http\Controllers\Concerns;

use App\Constants\HttpHeaders;
use RuntimeException;
use SimpleXMLElement;
use Symfony\Component\HttpFoundation\Response;

trait ReturnsXmlResponse
{
    public function xmlResponse(SimpleXMLElement|string $xml, int $status = 200): Response
    {
        $content = $xml;

        if ($xml instanceof SimpleXMLElement) {
            $content = $xml->asXML();

            if ($content === false) {
                throw new RuntimeException('Failed to serialize XML response.');
            }
        }

        return response($content, $status)
            ->header(HttpHeaders::CONTENT_TYPE, HttpHeaders::APPLICATION_XML);
    }
}
