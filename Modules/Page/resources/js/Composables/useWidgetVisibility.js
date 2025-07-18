import {computed} from "vue";
import {usePage} from "@inertiajs/vue3";

export function useWidgetVisibility(props) {
    const visible = computed(() => {
        const auth = usePage().props?.auth?.user ?? null;
        const visibility = props;

        if (visibility === 'always' || (auth && visibility === 'logged_in')) {
            return true;
        }

        return !(auth && visibility === 'guest');
    });

    return { visible };
}
