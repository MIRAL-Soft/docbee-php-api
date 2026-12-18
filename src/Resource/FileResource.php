<?php

declare(strict_types=1);

namespace miralsoft\docbee\api\Resource;

use miralsoft\docbee\api\Client\HttpClientInterface;
use miralsoft\docbee\api\DTO\FileDTO;

/**
 * Provides access to Docbee file upload and download.
 *
 * ```php
 * // Upload, then reference the file promptly, e.g. as a ticket message attachment
 * $file = $client->files()->uploadContents($oggBytes, 'voice-note.ogg', 'audio/ogg');
 * $client->ticketMessages($ticketId)->add('Voice note', internal: true, attachments: [$file->getId()]);
 * ```
 *
 * **Unreferenced uploads are removed by Docbee.** Per the API specification an
 * uploaded file has to be referenced (for example as a message attachment) within a
 * reasonable time, otherwise the server considers it no longer needed and deletes it.
 * The API offers no endpoint to delete an upload explicitly.
 */
final class FileResource
{
    /** Longest file name sent to the server, in characters. */
    private const int MAX_FILENAME_LENGTH = 200;

    /** Name used when sanitising leaves nothing of the given file name. */
    private const string FALLBACK_FILENAME = 'upload';

    public function __construct(private readonly HttpClientInterface $http)
    {
    }

    /**
     * Uploads a file from memory (`POST /file/upload`, `multipart/form-data`).
     *
     * The upload has to be referenced promptly (for example as a ticket message
     * attachment); Docbee removes unreferenced uploads after a while.
     *
     * @param string      $contents Raw file bytes. Must not be empty.
     * @param string      $filename File name shown in Docbee. Sanitised before sending: path
     *                              components, double quotes, backslashes and control characters
     *                              (including CR/LF) are removed and the name is shortened to
     *                              200 characters, keeping the extension.
     * @param string|null $mimeType MIME type such as `audio/ogg`. Null lets the HTTP client
     *                              derive it from the file extension (`application/octet-stream`
     *                              when unknown).
     * @throws \InvalidArgumentException on empty contents or a malformed MIME type.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function uploadContents(string $contents, string $filename, ?string $mimeType = null): FileDTO
    {
        if ($contents === '') {
            throw new \InvalidArgumentException('FileResource::uploadContents(): $contents must not be empty.');
        }

        $part = [
            'name'     => 'file',
            'contents' => $contents,
            'filename' => self::sanitizeFilename($filename),
        ];

        if ($mimeType !== null) {
            $part['headers'] = ['Content-Type' => self::validateMimeType($mimeType)];
        }

        return FileDTO::fromArray($this->http->postMultipart('file/upload', [$part]));
    }

    /**
     * Uploads a file from the local file system.
     *
     * The file is read completely into memory before the request, so a retried request
     * (HTTP 429) sends exactly the same bytes. See {@see uploadContents()} for the rules
     * on file names, MIME types and the retention of unreferenced uploads.
     *
     * @param string      $path     Readable local file.
     * @param string|null $filename File name shown in Docbee; defaults to the base name of `$path`.
     * @param string|null $mimeType MIME type; null derives it from the file extension.
     * @throws \InvalidArgumentException when the file is missing, unreadable or empty.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function uploadFromPath(string $path, ?string $filename = null, ?string $mimeType = null): FileDTO
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new \InvalidArgumentException('FileResource::uploadFromPath(): file does not exist or is not readable.');
        }

        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new \InvalidArgumentException('FileResource::uploadFromPath(): file could not be read.');
        }

        return $this->uploadContents($contents, $filename ?? basename($path), $mimeType);
    }

    /**
     * Uploads a file from base64-encoded data (`POST /file/uploadBase64`, JSON body).
     *
     * Meant for data that already arrives base64-encoded, for example from a webhook or
     * another JSON API, so it does not have to be decoded first. For raw bytes use
     * {@see uploadContents()}, which sends a third less data. The same retention rule
     * applies: reference the upload promptly.
     *
     * @param string $base64Data Base64-encoded file contents (standard alphabet, padding optional).
     * @param string $filename   File name shown in Docbee; sanitised like in {@see uploadContents()}.
     * @param string $mimeType   MIME type such as `image/png`. Required by the endpoint.
     * @throws \InvalidArgumentException when the data is empty or not valid base64, or the MIME
     *                                   type is malformed.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function uploadBase64(string $base64Data, string $filename, string $mimeType): FileDTO
    {
        $data = (string) preg_replace('/\s+/', '', $base64Data);
        if ($data === '' || base64_decode($data, true) === false) {
            throw new \InvalidArgumentException(
                'FileResource::uploadBase64(): $base64Data is empty or not valid base64.'
            );
        }

        return FileDTO::fromArray($this->http->post('file/uploadBase64', [
            'mimetype' => self::validateMimeType($mimeType),
            'filename' => self::sanitizeFilename($filename),
            'data'     => $data,
        ]));
    }

    /**
     * Creates a file from text or base64 data (`POST /file/writeFile`, JSON body).
     *
     * Per the API specification `$data` may be plain text, stored as UTF-8, or a
     * base64-encoded string. The specification does not say how the server tells the two
     * apart, so text that is itself valid base64 may be decoded. When the exact bytes
     * matter, use {@see uploadContents()} instead.
     *
     * @param string $data     File contents as text or base64. Must not be empty.
     * @param string $filename File name shown in Docbee; sanitised like in {@see uploadContents()}.
     * @param string $mimeType MIME type; defaults to `text/plain`.
     * @throws \InvalidArgumentException on empty data or a malformed MIME type.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function writeFile(string $data, string $filename, string $mimeType = 'text/plain'): FileDTO
    {
        if ($data === '') {
            throw new \InvalidArgumentException('FileResource::writeFile(): $data must not be empty.');
        }

        return FileDTO::fromArray($this->http->post('file/writeFile', [
            'mimetype' => self::validateMimeType($mimeType),
            'filename' => self::sanitizeFilename($filename),
            'data'     => $data,
        ]));
    }

    /**
     * Upload a file.
     *
     * @deprecated This method sends a JSON body, but `POST /file/upload` only accepts
     *             `multipart/form-data` with a binary `file` part, so it cannot upload a
     *             file. Use {@see uploadContents()} or {@see uploadFromPath()} instead.
     *             It will be removed in the next major version.
     *
     * @param array<string, mixed> $data
     */
    #[\Deprecated(
        message: 'the endpoint needs multipart/form-data; use uploadContents() or uploadFromPath() instead',
        since: '2.0.0',
    )]
    public function upload(array $data): FileDTO
    {
        // PHP 8.4 and newer report the deprecation through the #[\Deprecated] attribute.
        if (PHP_VERSION_ID < 80400) {
            @trigger_error(
                'FileResource::upload() is deprecated: the endpoint needs multipart/form-data. '
                . 'Use uploadContents() or uploadFromPath() instead.',
                E_USER_DEPRECATED,
            );
        }

        return FileDTO::fromArray($this->http->post('file/upload', $data));
    }

    /**
     * Downloads a file and returns its raw bytes.
     *
     * The endpoint returns `application/octet-stream` (binary, per OpenAPI spec);
     * previously this method JSON-parsed the response and always failed on real files.
     *
     * @return string Raw file bytes.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function download(int $id): string
    {
        return $this->http->getRaw("file/{$id}/download");
    }

    /**
     * Returns the file's raw bytes for inline display (`Content-Disposition: inline`).
     *
     * Same binary response as {@see download()} (`application/octet-stream` per spec).
     *
     * @return string Raw file bytes.
     * @throws \miralsoft\docbee\api\Exception\DocbeeApiException
     */
    public function show(int $id): string
    {
        return $this->http->getRaw("file/{$id}/show");
    }

    /**
     * Makes a file name safe for the `Content-Disposition` header of a multipart part.
     *
     * The HTTP client writes the name into `filename="..."` without escaping, so a
     * double quote, CR or LF in a name taken from outside (a chat attachment, an e-mail)
     * could end the header early or inject a new one.
     */
    private static function sanitizeFilename(string $filename): string
    {
        // Path components: keep only the last segment, for both separator styles.
        $name = str_replace('\\', '/', $filename);
        $slash = strrpos($name, '/');
        if ($slash !== false) {
            $name = substr($name, $slash + 1);
        }

        // Control characters (C0 including CR/LF/TAB, DEL, C1) and double quotes.
        $name = (string) preg_replace('/[\x00-\x1F\x7F"]|\xC2[\x80-\x9F]/', '', $name);
        $name = trim($name);

        if ($name === '' || $name === '.' || $name === '..') {
            return self::FALLBACK_FILENAME;
        }

        if (mb_strlen($name) > self::MAX_FILENAME_LENGTH) {
            $dot       = strrpos($name, '.');
            $extension = $dot !== false && $dot > 0 ? substr($name, $dot) : '';
            if (mb_strlen($extension) > 20) {
                $extension = '';
            }
            $name = mb_substr($name, 0, self::MAX_FILENAME_LENGTH - mb_strlen($extension)) . $extension;
        }

        return $name;
    }

    /**
     * Accepts `type/subtype` with optional parameters and nothing that could break a header.
     *
     * @throws \InvalidArgumentException
     */
    private static function validateMimeType(string $mimeType): string
    {
        if (preg_match('#^[A-Za-z0-9][A-Za-z0-9!\#$&^_.+-]*/[A-Za-z0-9][A-Za-z0-9!\#$&^_.+-]*(\s*;[^\x00-\x1F\x7F]*)?$#', $mimeType) !== 1) {
            throw new \InvalidArgumentException('FileResource: malformed MIME type.');
        }

        return $mimeType;
    }
}
