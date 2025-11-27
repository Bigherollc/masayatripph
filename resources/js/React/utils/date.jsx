import {
    lightFormat,
    isSameDay,
    parse,
    isDate,
    parseISO,
    fromUnixTime,
    addSeconds,
    subDays,
    format,
    addMinutes,
    formatDistance,
    isToday,
    differenceInMinutes,
} from "date-fns";

const dateFormat = "dd-MM-yyyy";
const timeFormat = "HH:mm:ss";
const dateTimeFormat = "dd-MM-yyyy HH:mm:ss";
const interviewDateTimeFormatDay = "MMM c";
const interviewDateTimeFormatTime = "h:mm a";
const sqlDateFormat = "yyyy-MM-dd";
const dateTime = "yyyy-MM-dd HH:mm";
const time = "HH:mm";
const billingDateFormat = "dd MMM yyyy";
const jobDateFormat = "dd MMM yyyy";
const jobExpireFormat = "MMM dd yyyy";
const premiumExpireFormat = "MMM dd, yyyy";

export function formatPremiumExpireDate(date) {
    return date
        ? format(isDate(date) ? date : parseISO(date), premiumExpireFormat)
        : "";
}

export function formatBillingDate(date) {
    return format(isDate(date) ? date : parseISO(date), billingDateFormat);
}

export function formatJobDate(date) {
    return format(isDate(date) ? date : parseISO(date), jobDateFormat);
}

export function formatCustomDate(date, stringFormat) {
    return date
        ? format(isDate(date) ? date : parseISO(date), stringFormat)
        : "";
}

export function formatCustomDistance(date, options) {
    return date
        ? formatDistance(
              isDate(date) ? date : parseISO(date),
              new Date(),
              options
          )
        : "";
}

export function formatJobExpireDate(date) {
    return date
        ? format(isDate(date) ? date : parseISO(date), jobExpireFormat)
        : "";
}

export function formatEndDate(date) {
    return format(
        subDays(isDate(date) ? date : parseISO(date), 1),
        billingDateFormat
    );
}

export function formatDateRange({ startDate, endDate }) {
    return isSameDay(startDate, endDate)
        ? lightFormat(startDate, dateFormat)
        : `${lightFormat(startDate, dateFormat)} to ${lightFormat(
              endDate,
              dateFormat
          )}`;
}

export function formatDate(date) {
    return date
        ? lightFormat(
              isDate(date)
                  ? date
                  : isNaN(date)
                  ? parseISO(date)
                  : fromUnixTime(date),
              dateFormat
          )
        : "";
}

export function formatSqlDate(date) {
    return date
        ? lightFormat(
              isDate(date)
                  ? date
                  : isNaN(date)
                  ? parseISO(date)
                  : fromUnixTime(date),
              sqlDateFormat
          )
        : "";
}

export function formatTime(date) {
    return date
        ? lightFormat(
              isDate(date)
                  ? date
                  : isNaN(date)
                  ? parseISO(date)
                  : fromUnixTime(date),
              timeFormat
          )
        : "";
}

export function formatDateTime(date) {
    return date
        ? lightFormat(
              isDate(date)
                  ? date
                  : isNaN(date)
                  ? parseISO(date)
                  : fromUnixTime(date),
              dateTimeFormat
          )
        : "";
}

export function formatInterviewDateTime(date) {
    return date
        ? `${format(
              isDate(date)
                  ? date
                  : isNaN(date)
                  ? parseISO(date)
                  : fromUnixTime(date),
              interviewDateTimeFormatDay
          )}\n${format(
              isDate(date)
                  ? date
                  : isNaN(date)
                  ? parseISO(date)
                  : fromUnixTime(date),
              interviewDateTimeFormatTime
          )}`
        : "";
}

export function convertDate(str) {
    return parse(str, dateFormat, new Date());
}

export function convertZone(date, time_zone) {
    return format(
        addMinutes(
            addSeconds(parseISO(date), time_zone),
            parseISO(date).getTimezoneOffset()
        ),
        dateTime
    );
}

export function convertZoneTime(date, time_zone) {
    return date
        ? lightFormat(
              isDate(date)
                  ? date
                  : isNaN(date)
                  ? addMinutes(
                        addSeconds(parseISO(date), time_zone),
                        parseISO(date).getTimezoneOffset()
                    )
                  : fromUnixTime(date),
              time
          )
        : "";
}

export function checkToday(str) {
    const updatedAt = parseISO(str);
    return isToday(updatedAt);
}

export function formatForJac(str) {
    const updatedAt = parseISO(str);
    if (isToday(updatedAt)) {
        const availableAt = addMinutes(updatedAt, 10);
        const diff = differenceInMinutes(availableAt, new Date());
        console.log(
            "diffff",
            updatedAt,
            ",",
            availableAt,
            ",",
            new Date(),
            diff
        );
        if (diff > 1) {
            return diff + " minutes";
        } else {
            return "1 minute";
        }
    }
}
