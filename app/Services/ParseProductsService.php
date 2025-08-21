<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;

class ParseProductsService
{
    public static function parseProductsFromXml(string $feedUrl)
    {
        $response = Http::timeout(15)
            ->withHeaders([
                'Accept' => 'application/xml, text/xml;q=0.9, */*;q=0.1',
                'User-Agent' => 'AI-Products-Recommendation/1.0 (+https://example.com)',
            ])
            ->get($feedUrl);

        if (!$response->successful()) {
            throw new \RuntimeException('Failed to fetch feed URL. Status: ' . $response->status());
        }

        $body = $response->body();

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($body);
        if ($xml === false) {
            $errors = array_map(static fn($e) => $e->message, libxml_get_errors());
            throw new \RuntimeException('Feed is not valid XML. Errors: ' . implode('; ', $errors));
        }

        if (count($xml->entry) === 0) {
            throw new \RuntimeException('No entries/items found in feed.');
        }

        $products = collect();

        foreach ($xml->entry as $entry) {
            $entryFields = self::extractEntryFields($entry->children('http://base.google.com/ns/1.0'));

            $contentHash = hash('sha256', serialize(json_encode($entryFields)));

            $products->push(
                Product::make([
                    'external_id' => $entryFields['id'],
                    'content_hash' => $contentHash,
                    'google_feed_data' => $entryFields,
                ])
            );
        }

        if (empty($products)) {
            throw new \RuntimeException('Feed parsed but no valid sample entries were found.');
        }

        return $products;
    }

    protected static function extractEntryFields(\SimpleXMLElement $entry): array
    {
        $data = [];

        foreach ($entry as $key => $value) {
            $text = trim((string) $value);

            if (array_key_exists($key, $data)) {
                if (!is_array($data[$key])) {
                    $data[$key] = [$data[$key]];
                }
                $data[$key][] = $text;
            }
            else {
                $data[$key] = $text;
            }
        }

        return $data;
    }
}
