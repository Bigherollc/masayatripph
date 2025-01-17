import { isDate } from "date-fns";
import { formatDate } from "./date";

const defaultHeaders = {
    Accept: "application/json",
    "Content-Type": "application/json",
};

function parseDataToString(data) {
    let d;
    if (data) {
        d = {};
        Object.keys(data).forEach((k) => {
            const v = data[k];
            switch (typeof v) {
                case "object":
                    if (isDate(v)) {
                        d[k] = formatDate(v);
                    } else if (Array.isArray(v)) {
                        d[k] = v;
                    } else {
                        d[k] = parseDataToString(v);
                    }
                    break;
                default:
                    d[k] = v;
                    break;
            }
        });
    }
    return d;
}

export function getUrlNBody(url, data, method = "GET") {
    switch (method) {
        case "GET":
            return {
                url: `${url}${
                    data
                        ? `?${new URLSearchParams(
                              parseDataToString(data)
                          ).toString()}`
                        : ""
                }`,
            };
    }
    return {
        url,
        body: JSON.stringify(parseDataToString(data)),
    };
}

export default async function fetcher(
    rawUrl,
    data,
    method = "GET",
    token,
    origin,
    isEventStream = false
) {
    const { url, body } = getUrlNBody(rawUrl, data, method);
    const headers = { ...defaultHeaders, Authorization: token };
    if (origin) {
        headers.origin = origin;
    }
    const res = await fetch(url, {
        headers,
        method,
        body,
    });

    if (!res.ok) {
        let error = new Error("HTTP status code: " + res.status);
        error.info = await res.json();
        error.status = res.status;
        throw error;
    }
    if (isEventStream) {
        return res;
    } else {
        return res.json();
    }
}

export async function getFetcher(rawUrl, data, token, origin) {
    return fetcher(rawUrl, data, "GET", token, origin);
}

export async function postFetcher(rawUrl, data, token, origin, isEventStream) {
    return fetcher(rawUrl, data, "POST", token, origin, isEventStream);
}

export async function putFetcher(rawUrl, data, token, origin) {
    return fetcher(rawUrl, data, "PUT", token, origin);
}
export async function patchFetcher(rawUrl, data, token, origin) {
    return fetcher(rawUrl, data, "PATCH", token, origin);
}
export async function deleteFetcher(rawUrl, data, token, origin) {
    return fetcher(rawUrl, data, "DELETE", token, origin);
}
