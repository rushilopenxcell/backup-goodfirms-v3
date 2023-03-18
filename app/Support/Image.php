<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Exception\NotReadableException;
use Intervention\Image\Exception\InvalidArgumentException;
use Intervention\Image\Facades\Image as InterventionImage;

class Image
{
    /**
     * Resize to desired width and/or height
     *
     * @param mixed $source
     * @param int|null $width
     * @param int|null $height
     * @return \Intervention\Image\Image|null
     */
    public static function resize(mixed $source, ?int $width, ?int $height)
    {
        try {
            $source = InterventionImage::make($source);
            return $source->resize($width, $height);
        } catch ( NotReadableException $e ) {
            return null;
        } catch ( InvalidArgumentException $e ) {
            return null;
        }
    }

    /**
     * Resize to desired width and/or height and get to encoded string
     *
     * @param mixed $source
     * @param int|null $width
     * @param int|null $height
     * @param string $format
     * @param int $quality
     * @return \Intervention\Image\Image
     */
    public static function resizeAndEncode(mixed $source, ?int $width, ?int $height, string $format = 'jpg', int $quality = 100)
    {
        $source = static::resize($source, $width, $height);
        return ( $source ) ?  (string) $source->encode($format, $quality) : '';
    }

    /**
     * Resize to desired width and/or height and store to desired destination
     *
     * @param mixed $source
     * @param int|null $width
     * @param int|null $height
     * @param string $format
     * @param int $quality
     * @param string $path
     * @return bool
     */
    public static function resizeAndStore(mixed $source, ?int $width, ?int $height, string $format = 'jpg', int $quality = 100, string $path)
    {
        if( !empty( $path ) ) {
            try {
                $source = InterventionImage::make($source);
                $encodedSource = static::resizeAndEncode($source, $width, $height, $format, $quality);
                return Storage::put($path, $encodedSource, config('image.storage_options', []));
            }  catch (Exception $e) {
                return false;
            }
        } else
            return false;
    }

    /**
     * Starts encoding of current image
     *
     * @param mixed $source
     * @param string $format
     * @param int $quality
     * @return \Intervention\Image\Image
     */
    public static function encode(mixed $source, string $format = 'jpg', int $quality = 100)
    {
        $source = InterventionImage::make($source);
        return ( $source ) ?  (string) $source->encode($format, $quality) : '';
    }

    /**
     * encoding image and store to desired destination
     *
     * @param mixed $source
     * @param string $format
     * @param int $quality
     * @param string $path
     * @return bool
     */
    public static function encodeAndStore(mixed $source, string $format = 'jpg', int $quality = 100, string $path)
    {
        if( !empty( $path ) ) {
            try {
                $source = InterventionImage::make($source);
                $encodedSource = ( $source ) ?  (string) $source->encode($format, $quality) : '';
                return Storage::put($path, $encodedSource, config('image.storage_options', []));
            } catch (\Exception $e) {
                return false;
            }
        } else
            return false;
    }
}
