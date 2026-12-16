<?php

namespace Drupal\iiif_presentation_api\Encoder\V3;

use Drupal\serialization\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Encoder\JsonDecode;
use Symfony\Component\Serializer\Encoder\JsonEncode;

/**
 * IIIF Presentation v3 encoder.
 */
class IiifP extends JsonEncoder {

  /**
   * The content type that this encoder supports.
   *
   * @var string
   */
  public const CONTENT_TYPE = 'application/ld+json;profile="http://iiif.io/api/presentation/3/context.json"';

  /**
   * The format that this encoder supports.
   *
   * @var array
   */
  protected static $format = ['iiif-p-v3'];

  /**
   * Constructor.
   *
   * Uses the same encoding options as core's JSON encoder, but leaves slashes
   * unescaped: manifests are full of URLs, and "https:\/\/..." both bloats
   * them and keeps tools that rewrite URLs in transit (such as EZproxy) from
   * recognizing them. Escaping "/" only matters for "</" inside HTML, which
   * JSON_HEX_TAG already covers.
   */
  public function __construct(?JsonEncode $encodingImpl = NULL, ?JsonDecode $decodingImpl = NULL) {
    parent::__construct(
      $encodingImpl ?? new JsonEncode([
        JsonEncode::OPTIONS => JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_SLASHES,
      ]),
      $decodingImpl,
    );
  }

}
