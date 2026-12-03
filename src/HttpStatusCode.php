<?php

declare(strict_types=1);

namespace Initearth\ThinkEnums;

/**
 * 常用 HTTP 状态码枚举，取自 Symfony HttpFoundation Response。
 */
enum HttpStatusCode: int implements EnhancedEnum
{
    use EnumEnhance;

    public static function defaultMessages(string $group = EnhancedEnum::DEFAULT_GROUP): array
    {
        return [
            'HTTP_CONTINUE'                             => '继续',
            'HTTP_SWITCHING_PROTOCOLS'                  => '切换协议',
            'HTTP_PROCESSING'                           => '处理中',
            'HTTP_EARLY_HINTS'                          => '早期提示',
            'HTTP_OK'                                   => '请求成功',
            'HTTP_CREATED'                              => '已创建',
            'HTTP_ACCEPTED'                             => '已接受',
            'HTTP_NON_AUTHORITATIVE_INFORMATION'        => '非权威信息',
            'HTTP_NO_CONTENT'                           => '无内容',
            'HTTP_RESET_CONTENT'                        => '重置内容',
            'HTTP_PARTIAL_CONTENT'                      => '部分内容',
            'HTTP_MULTI_STATUS'                         => '多状态',
            'HTTP_ALREADY_REPORTED'                     => '已报告',
            'HTTP_IM_USED'                              => '已使用 IM',
            'HTTP_MULTIPLE_CHOICES'                     => '多种选择',
            'HTTP_MOVED_PERMANENTLY'                    => '永久移动',
            'HTTP_FOUND'                                => '临时移动',
            'HTTP_SEE_OTHER'                            => '查看其他位置',
            'HTTP_NOT_MODIFIED'                         => '未修改',
            'HTTP_USE_PROXY'                            => '使用代理',
            'HTTP_RESERVED'                             => '已保留',
            'HTTP_TEMPORARY_REDIRECT'                   => '临时重定向',
            'HTTP_PERMANENTLY_REDIRECT'                 => '永久重定向',
            'HTTP_BAD_REQUEST'                          => '请求错误',
            'HTTP_UNAUTHORIZED'                         => '未授权',
            'HTTP_PAYMENT_REQUIRED'                     => '需要付款',
            'HTTP_FORBIDDEN'                            => '禁止访问',
            'HTTP_NOT_FOUND'                            => '未找到',
            'HTTP_METHOD_NOT_ALLOWED'                   => '方法不允许',
            'HTTP_NOT_ACCEPTABLE'                       => '不可接受',
            'HTTP_PROXY_AUTHENTICATION_REQUIRED'        => '需要代理认证',
            'HTTP_REQUEST_TIMEOUT'                      => '请求超时',
            'HTTP_CONFLICT'                             => '冲突',
            'HTTP_GONE'                                 => '已删除',
            'HTTP_LENGTH_REQUIRED'                      => '需要内容长度',
            'HTTP_PRECONDITION_FAILED'                  => '前置条件失败',
            'HTTP_REQUEST_ENTITY_TOO_LARGE'             => '请求实体过大',
            'HTTP_REQUEST_URI_TOO_LONG'                 => '请求 URI 过长',
            'HTTP_UNSUPPORTED_MEDIA_TYPE'               => '不支持的媒体类型',
            'HTTP_REQUESTED_RANGE_NOT_SATISFIABLE'      => '请求范围不满足',
            'HTTP_EXPECTATION_FAILED'                   => '期望失败',
            'HTTP_I_AM_A_TEAPOT'                        => '我是茶壶',
            'HTTP_MISDIRECTED_REQUEST'                  => '错误路由请求',
            'HTTP_UNPROCESSABLE_ENTITY'                 => '无法处理的实体',
            'HTTP_LOCKED'                               => '已锁定',
            'HTTP_FAILED_DEPENDENCY'                    => '依赖失败',
            'HTTP_TOO_EARLY'                            => '过早请求',
            'HTTP_UPGRADE_REQUIRED'                     => '需要升级协议',
            'HTTP_PRECONDITION_REQUIRED'                => '需要前置条件',
            'HTTP_TOO_MANY_REQUESTS'                    => '请求过多',
            'HTTP_REQUEST_HEADER_FIELDS_TOO_LARGE'      => '请求头字段过大',
            'HTTP_UNAVAILABLE_FOR_LEGAL_REASONS'        => '因法律原因不可用',
            'HTTP_INTERNAL_SERVER_ERROR'                => '服务器内部错误',
            'HTTP_NOT_IMPLEMENTED'                      => '未实现',
            'HTTP_BAD_GATEWAY'                          => '网关错误',
            'HTTP_SERVICE_UNAVAILABLE'                  => '服务不可用',
            'HTTP_GATEWAY_TIMEOUT'                      => '网关超时',
            'HTTP_VERSION_NOT_SUPPORTED'                => 'HTTP 版本不支持',
            'HTTP_VARIANT_ALSO_NEGOTIATES_EXPERIMENTAL' => '变体也协商（实验性）',
            'HTTP_INSUFFICIENT_STORAGE'                 => '存储空间不足',
            'HTTP_LOOP_DETECTED'                        => '检测到循环',
            'HTTP_NOT_EXTENDED'                         => '未扩展',
            'HTTP_NETWORK_AUTHENTICATION_REQUIRED'      => '需要网络认证',
        ];
    }

    case HTTP_CONTINUE = 100;
    case HTTP_SWITCHING_PROTOCOLS = 101;
    case HTTP_PROCESSING = 102;            // RFC2518
    case HTTP_EARLY_HINTS = 103;           // RFC8297
    case HTTP_OK = 200;
    case HTTP_CREATED = 201;
    case HTTP_ACCEPTED = 202;
    case HTTP_NON_AUTHORITATIVE_INFORMATION = 203;
    case HTTP_NO_CONTENT = 204;
    case HTTP_RESET_CONTENT = 205;
    case HTTP_PARTIAL_CONTENT = 206;
    case HTTP_MULTI_STATUS = 207;          // RFC4918
    case HTTP_ALREADY_REPORTED = 208;      // RFC5842
    case HTTP_IM_USED = 226;               // RFC3229
    case HTTP_MULTIPLE_CHOICES = 300;
    case HTTP_MOVED_PERMANENTLY = 301;
    case HTTP_FOUND = 302;
    case HTTP_SEE_OTHER = 303;
    case HTTP_NOT_MODIFIED = 304;
    case HTTP_USE_PROXY = 305;
    case HTTP_RESERVED = 306;
    case HTTP_TEMPORARY_REDIRECT = 307;
    case HTTP_PERMANENTLY_REDIRECT = 308;  // RFC7238
    case HTTP_BAD_REQUEST = 400;
    case HTTP_UNAUTHORIZED = 401;
    case HTTP_PAYMENT_REQUIRED = 402;
    case HTTP_FORBIDDEN = 403;
    case HTTP_NOT_FOUND = 404;
    case HTTP_METHOD_NOT_ALLOWED = 405;
    case HTTP_NOT_ACCEPTABLE = 406;
    case HTTP_PROXY_AUTHENTICATION_REQUIRED = 407;
    case HTTP_REQUEST_TIMEOUT = 408;
    case HTTP_CONFLICT = 409;
    case HTTP_GONE = 410;
    case HTTP_LENGTH_REQUIRED = 411;
    case HTTP_PRECONDITION_FAILED = 412;
    case HTTP_REQUEST_ENTITY_TOO_LARGE = 413;
    case HTTP_REQUEST_URI_TOO_LONG = 414;
    case HTTP_UNSUPPORTED_MEDIA_TYPE = 415;
    case HTTP_REQUESTED_RANGE_NOT_SATISFIABLE = 416;
    case HTTP_EXPECTATION_FAILED = 417;
    case HTTP_I_AM_A_TEAPOT = 418;
    case HTTP_MISDIRECTED_REQUEST = 421;
    case HTTP_UNPROCESSABLE_ENTITY = 422;
    case HTTP_LOCKED = 423;
    case HTTP_FAILED_DEPENDENCY = 424;
    case HTTP_TOO_EARLY = 425;
    case HTTP_UPGRADE_REQUIRED = 426;
    case HTTP_PRECONDITION_REQUIRED = 428;
    case HTTP_TOO_MANY_REQUESTS = 429;
    case HTTP_REQUEST_HEADER_FIELDS_TOO_LARGE = 431;
    case HTTP_UNAVAILABLE_FOR_LEGAL_REASONS = 451;
    case HTTP_INTERNAL_SERVER_ERROR = 500;
    case HTTP_NOT_IMPLEMENTED = 501;
    case HTTP_BAD_GATEWAY = 502;
    case HTTP_SERVICE_UNAVAILABLE = 503;
    case HTTP_GATEWAY_TIMEOUT = 504;
    case HTTP_VERSION_NOT_SUPPORTED = 505;
    case HTTP_VARIANT_ALSO_NEGOTIATES_EXPERIMENTAL = 506;
    case HTTP_INSUFFICIENT_STORAGE = 507;
    case HTTP_LOOP_DETECTED = 508;
    case HTTP_NOT_EXTENDED = 510;
    case HTTP_NETWORK_AUTHENTICATION_REQUIRED = 511;
}
