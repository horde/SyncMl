<?php

/**
 * Copyright 2005-2026 Horde LLC (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 *
 * @author  Karsten Fourmont <karsten@horde.org>
 * @package SyncMl
 */
class Horde_SyncMl
{
    public const ALERT_DISPLAY = 100;

    public const ALERT_TWO_WAY = 200;
    public const ALERT_SLOW_SYNC = 201;
    public const ALERT_ONE_WAY_FROM_CLIENT = 202;
    public const ALERT_REFRESH_FROM_CLIENT = 203;
    public const ALERT_ONE_WAY_FROM_SERVER = 204;
    public const ALERT_REFRESH_FROM_SERVER = 205;

    // Not implemented.
    public const ALERT_TWO_WAY_BY_SERVER = 206;
    public const ALERT_ONE_WAY_FROM_CLIENT_BY_SERVER = 207;
    public const ALERT_REFRESH_FROM_CLIENT_BY_SERVER = 208;
    public const ALERT_ONE_WAY_FROM_SERVER_BY_SERVER = 209;
    public const ALERT_REFRESH_FROM_SERVER_BY_SERVER = 210;

    public const ALERT_RESULT_ALERT =   221;
    public const ALERT_NEXT_MESSAGE =   222;
    public const ALERT_NO_END_OF_DATA = 223;

    // Not (really) implemented.
    public const ALERT_SUSPEND =        224; // New in SyncML 1.2
    public const ALERT_RESUME =         225; // New in SyncML 1.2

    public const MIME_SYNCML_XML = 'application/vnd.syncml+xml';
    public const MIME_SYNCML_WBXML = 'application/vnd.syncml+wbxml';

    public const MIME_SYNCML_DEVICE_INFO_XML = 'application/vnd.syncml-devinf+xml';
    public const MIME_SYNCML_DEVICE_INFO_WBXML = 'application/vnd.syncml-devinf+wbxml';

    public const MIME_TEXT_PLAIN = 'text/plain';
    public const MIME_VCARD_V21 = 'text/x-vcard';
    public const MIME_VCARD_V30 = 'text/vcard';

    public const MIME_VCALENDAR = 'text/x-vcalendar';
    public const MIME_ICALENDAR = 'text/calendar';
    public const MIME_XML_ICALENDAR = 'application/vnd.syncml-xcal';

    public const MIME_MESSAGE = 'text/message';

    public const MIME_SYNCML_XML_EMAIL = 'application/vnd.syncml-xmsg';
    public const MIME_SYNCML_XML_BOOKMARK = 'application/vnd.syncml-xbookmark';
    public const MIME_SYNCML_RELATIONAL_OBJECT = 'application/vnd.syncml-xrelational';

    public const RESPONSE_IN_PROGRESS = 101;

    public const RESPONSE_OK = 200;
    public const RESPONSE_ITEM_ADDED = 201;
    public const RESPONSE_ACCEPTED_FOR_PROCESSING = 202;
    public const RESPONSE_NONAUTHORIATATIVE_RESPONSE = 203;
    public const RESPONSE_NO_CONTENT = 204;
    public const RESPONSE_RESET_CONTENT = 205;
    public const RESPONSE_PARTIAL_CONTENT = 206;
    public const RESPONSE_CONFLICT_RESOLVED_WITH_MERGE = 207;
    public const RESPONSE_CONFLICT_RESOLVED_WITH_CLIENT_WINNING = 208;
    public const RESPONSE_CONFILCT_RESOLVED_WITH_DUPLICATE = 209;
    public const RESPONSE_DELETE_WITHOUT_ARCHIVE = 210;
    public const RESPONSE_ITEM_NO_DELETED = 211;
    public const RESPONSE_AUTHENTICATION_ACCEPTED = 212;
    public const RESPONSE_CHUNKED_ITEM_ACCEPTED_AND_BUFFERED = 213;
    public const RESPONSE_OPERATION_CANCELLED = 214;
    public const RESPONSE_NO_EXECUTED = 215;
    public const RESPONSE_ATOMIC_ROLL_BACK_OK = 216;

    public const RESPONSE_MULTIPLE_CHOICES = 300;
    // Need to change names.
    // const RESPONSE_MULTIPLE_CHOICES = 301;
    // const RESPONSE_MULTIPLE_CHOICES = 302;
    // const RESPONSE_MULTIPLE_CHOICES = 303;
    // const RESPONSE_MULTIPLE_CHOICES = 304;
    public const RESPONSE_USE_PROXY = 305;

    public const RESPONSE_BAD_REQUEST = 400;
    public const RESPONSE_INVALID_CREDENTIALS = 401;
    // Need to change names.
    // const RESPONSE_INVALID_CREDENTIALS = 402;
    // const RESPONSE_INVALID_CREDENTIALS = 403;
    public const RESPONSE_NOT_FOUND = 404;
    // Need to change names.
    // const RESPONSE_INVALID_CREDENTIALS = 405;
    // const RESPONSE_INVALID_CREDENTIALS = 406;
    public const RESPONSE_CREDENTIALS_MISSING = 407;
    // const RESPONSE_INVALID_CREDENTIALS = 408;
    // const RESPONSE_INVALID_CREDENTIALS = 409;
    // const RESPONSE_INVALID_CREDENTIALS = 410;
    public const RESPONSE_SIZE_REQUIRED = 411;
    // const RESPONSE_INVALID_CREDENTIALS = 412;
    // const RESPONSE_INVALID_CREDENTIALS = 413;
    // const RESPONSE_INVALID_CREDENTIALS = 414;
    // const RESPONSE_INVALID_CREDENTIALS = 415;
    public const RESPONSE_REQUEST_SIZE_TOO_BIG = 416;
    // Need to change names.
    // const RESPONSE_INVALID_CREDENTIALS = 417;
    // const RESPONSE_INVALID_CREDENTIALS = 418;
    // const RESPONSE_INVALID_CREDENTIALS = 419;
    // const RESPONSE_INVALID_CREDENTIALS = 420;
    // const RESPONSE_INVALID_CREDENTIALS = 421;
    // const RESPONSE_INVALID_CREDENTIALS = 422;
    // const RESPONSE_INVALID_CREDENTIALS = 423;
    public const RESPONSE_SIZE_MISMATCH = 424;

    public const RESPONSE_COMMAND_FAILED = 500;
    // Need to change names.
    // const RESPONSE_COMMAND_FAILED = 501;
    // const RESPONSE_COMMAND_FAILED = 502;
    // const RESPONSE_COMMAND_FAILED = 503;
    // const RESPONSE_COMMAND_FAILED = 504;
    // const RESPONSE_COMMAND_FAILED = 505;
    // const RESPONSE_COMMAND_FAILED = 506;
    // const RESPONSE_COMMAND_FAILED = 507;
    public const RESPONSE_REFRESH_REQUIRED = 508;
    // const RESPONSE_COMMAND_FAILED = 509;
    // const RESPONSE_COMMAND_FAILED = 510;
    // const RESPONSE_COMMAND_FAILED = 511;
    // const RESPONSE_COMMAND_FAILED = 512;
    // const RESPONSE_COMMAND_FAILED = 513;
    // const RESPONSE_COMMAND_FAILED = 514;
    // const RESPONSE_COMMAND_FAILED = 515;
    // const RESPONSE_ATOMIC_ROLL_BACK_FAILED = 516;

    public const NAME_SPACE_URI_SYNCML = 'syncml:syncml';
    public const NAME_SPACE_URI_SYNCML_1_1 = 'syncml:syncml1.1';
    public const NAME_SPACE_URI_SYNCML_1_2 = 'syncml:syncml1.2';
    public const NAME_SPACE_URI_METINF = 'syncml:metinf';
    public const NAME_SPACE_URI_METINF_1_1 = 'syncml:metinf';
    public const NAME_SPACE_URI_METINF_1_2 = 'syncml:metinf';
    public const NAME_SPACE_URI_DEVINF = 'syncml:devinf';
    public const NAME_SPACE_URI_DEVINF_1_1 = 'syncml:devinf';
    public const NAME_SPACE_URI_DEVINF_1_2 = 'syncml:devinf';

    /**
     * Maximum Size of a data object. Currently global for all databases.
     */
    public const SERVER_MAXOBJSIZE = 1000000000;

    /**
     * Maximum size for one sync message as defined by SyncML protocol spec.
     */
    public const SERVER_MAXMSGSIZE = 1000000000;

    /**
     * Estimated size of an empty chunk when when splitting a message,
     * including MoreData tag.
     *
     * When splitting a message, we have to ensure that the size of the
     * complete message does not exceed MaxMsgSize sent by the client.
     */
    public const MSG_CHUNK_LEN = 180;

    /**
     * The "safety margin" for the closing tags when finishing a message.
     *
     * When exporting a data entry, we have to ensure that the size of the
     * complete message does not exceed MaxMsgSize sent by the client.
     */
    public const MSG_TRAILER_LEN = 150;

    /**
     * Standard size for a complete but empty SyncML message. Used in estimating
     * the size for a message.
     */
    public const MSG_DEFAULT_LEN = 1000;

    /**
     * If true the client uid<->server uid map will be deleted when a SlowSync
     * is requested.
     *
     * This produces duplicates if there are entries in the client and the
     * server.  This need to be true for the test conformance suite.
     */
    public const CONFIG_DELETE_MAP_ON_REQUESTED_SLOWSYNC = true;

    /**
     * If true the client uid<->server uid map will be deleted when a SlowSync
     * is done due to an anchor mismatch. An anchor mismatch may happen if a
     * session terminates unexpectedly.
     */
    public const CONFIG_DELETE_MAP_ON_ANCHOR_MISMATCH_SLOWSYNC = false;
}
