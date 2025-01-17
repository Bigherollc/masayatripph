import { API_VISA_AVAILABLE_COUNTRIES } from "../config/api";
import fetcher from "../utils/fetcher";
import { ZYLALABS_TOKEN } from "../config/app";

export default async function getVisaCountries() {
    const res = await fetcher(
        API_VISA_AVAILABLE_COUNTRIES,
        {},
        "GET",
        ZYLALABS_TOKEN
    );
    return res;
}
