import { API_VISA_GET_STATUS } from "../config/api";
import fetcher from "../utils/fetcher";
import { ZYLALABS_TOKEN } from "../config/app";

export default async function getVisaStatus() {
    const res = await fetcher(API_VISA_GET_STATUS, {}, "GET", ZYLALABS_TOKEN);
    return res;
}
