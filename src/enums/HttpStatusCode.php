<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums\enums;

use Initearth\ThinkEnums\contract\EnhancedEnum;
use Initearth\ThinkEnums\support\EnumEnhance;

/**
 * 常用 HTTP 状态码枚举，码值取自 Symfony HttpFoundation Response。
 *
 * 内置中文文案：未在语言包中覆盖的 case 回退到 defaultMessages()；
 * 需要其它语言时在语言包（<语言路径>/<语言集>/enums.php）中按 case 名覆盖即可。
 */
enum HttpStatusCode: int implements EnhancedEnum
{
    use EnumEnhance;

    /**
     * 内置中文文案，按 case name 索引。
     *
     * 语言包按 case 名覆盖，优先级高于本表。
     */
    public const array MESSAGES = [
        'CONTINUE'                  => '继续',
        'SWITCHING_PROTOCOLS'       => '切换协议',
        'OK'                        => '操作成功',
        'CREATED'                   => '创建成功',
        'ACCEPTED'                  => '已接受',
        'NO_CONTENT'                => '处理成功',
        'MOVED_PERMANENTLY'         => '永久重定向',
        'FOUND'                     => '临时重定向',
        'NOT_MODIFIED'              => '未修改',
        'BAD_REQUEST'               => '请求参数错误',
        'UNAUTHORIZED'              => '未登录或登录已过期',
        'FORBIDDEN'                 => '没有访问权限',
        'NOT_FOUND'                 => '请求的资源不存在',
        'METHOD_NOT_ALLOWED'        => '请求方法不允许',
        'REQUEST_TIMEOUT'           => '请求超时',
        'CONFLICT'                  => '数据冲突',
        'REQUEST_ENTITY_TOO_LARGE'  => '上传内容过大',
        'UNSUPPORTED_MEDIA_TYPE'    => '不支持的媒体类型',
        'UNPROCESSABLE_ENTITY'      => '验证失败',
        'TOO_MANY_REQUESTS'         => '请求过于频繁',
        'INTERNAL_SERVER_ERROR'     => '服务器内部错误',
        'NOT_IMPLEMENTED'           => '服务未实现',
        'BAD_GATEWAY'               => '网关错误',
        'SERVICE_UNAVAILABLE'       => '服务暂不可用',
        'GATEWAY_TIMEOUT'           => '网关超时',
    ];

    /**
     * 返回状态码类别：1xx => 1、2xx => 2，依此类推。
     */
    public function statusClass(): int
    {
        return intdiv($this->value, 100);
    }

    public function isSuccess(): bool
    {
        return $this->statusClass() === 2;
    }

    public function isRedirect(): bool
    {
        return $this->statusClass() === 3;
    }

    public function isClientError(): bool
    {
        return $this->statusClass() === 4;
    }

    public function isServerError(): bool
    {
        return $this->statusClass() === 5;
    }

    /**
     * 内置文案，按 case name 索引；语言包按 case 名覆盖，优先级更高。
     *
     * @return array<string, string>
     */
    public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
    {
        return $group === EnhancedEnum::DEFAULT_GROUP ? self::MESSAGES : [];
    }

    case CONTINUE = 100;
    case SWITCHING_PROTOCOLS = 101;
    case PROCESSING = 102;                         // RFC2518
    case EARLY_HINTS = 103;                        // RFC8297
    case OK = 200;
    case CREATED = 201;
    case ACCEPTED = 202;
    case NON_AUTHORITATIVE_INFORMATION = 203;
    case NO_CONTENT = 204;
    case RESET_CONTENT = 205;
    case PARTIAL_CONTENT = 206;
    case MULTI_STATUS = 207;                       // RFC4918
    case ALREADY_REPORTED = 208;                   // RFC5842
    case IM_USED = 226;                            // RFC3229
    case MULTIPLE_CHOICES = 300;
    case MOVED_PERMANENTLY = 301;
    case FOUND = 302;
    case SEE_OTHER = 303;
    case NOT_MODIFIED = 304;
    case USE_PROXY = 305;
    case RESERVED = 306;
    case TEMPORARY_REDIRECT = 307;
    case PERMANENTLY_REDIRECT = 308;               // RFC7238
    case BAD_REQUEST = 400;
    case UNAUTHORIZED = 401;
    case PAYMENT_REQUIRED = 402;
    case FORBIDDEN = 403;
    case NOT_FOUND = 404;
    case METHOD_NOT_ALLOWED = 405;
    case NOT_ACCEPTABLE = 406;
    case PROXY_AUTHENTICATION_REQUIRED = 407;
    case REQUEST_TIMEOUT = 408;
    case CONFLICT = 409;
    case GONE = 410;
    case LENGTH_REQUIRED = 411;
    case PRECONDITION_FAILED = 412;
    case REQUEST_ENTITY_TOO_LARGE = 413;
    case REQUEST_URI_TOO_LONG = 414;
    case UNSUPPORTED_MEDIA_TYPE = 415;
    case REQUESTED_RANGE_NOT_SATISFIABLE = 416;
    case EXPECTATION_FAILED = 417;
    case I_AM_A_TEAPOT = 418;
    case MISDIRECTED_REQUEST = 421;
    case UNPROCESSABLE_ENTITY = 422;
    case LOCKED = 423;
    case FAILED_DEPENDENCY = 424;
    case TOO_EARLY = 425;
    case UPGRADE_REQUIRED = 426;
    case PRECONDITION_REQUIRED = 428;
    case TOO_MANY_REQUESTS = 429;
    case REQUEST_HEADER_FIELDS_TOO_LARGE = 431;
    case UNAVAILABLE_FOR_LEGAL_REASONS = 451;
    case INTERNAL_SERVER_ERROR = 500;
    case NOT_IMPLEMENTED = 501;
    case BAD_GATEWAY = 502;
    case SERVICE_UNAVAILABLE = 503;
    case GATEWAY_TIMEOUT = 504;
    case VERSION_NOT_SUPPORTED = 505;
    case VARIANT_ALSO_NEGOTIATES_EXPERIMENTAL = 506;
    case INSUFFICIENT_STORAGE = 507;
    case LOOP_DETECTED = 508;
    case NOT_EXTENDED = 510;
    case NETWORK_AUTHENTICATION_REQUIRED = 511;
}
