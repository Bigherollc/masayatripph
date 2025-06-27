const $ = window.jQuery;

export const buildSelect = (
    documentId,
    dropdownParent,
    data,
    resourcePath,
    dataFormat,
    preSelectedValues
) => {
    const $selectElement = $(`#${documentId}`);
    const $dropdownParent = dropdownParent ? $(`#${dropdownParent}`) : null;

    // Initialize Select2 with base options
    const select = $selectElement.select2({
        width: "100%",
        dropdownParent: $dropdownParent,
        data: data || [],
        dropdownAutoWidth: true,
        ajax: {
            url: resourcePath,
            dataType: "json",
            data: (data) => ({ page: data.page || 0, term: data.term }),
            processResults: (data) => {
                return {
                    results: data.data.map((entity) => ({
                        id: entity.id,
                        text: dataFormat(entity),
                    })),
                    pagination: {
                        more: data.next_page_url != null,
                    },
                };
            },
        },
    });

    // Apply inline styles to Select2 container
    $selectElement.next(".select2-container").css({
        display: "block", // Ensure it respects visibility
        width: "100%", // Full width of parent
        position: "relative", // Proper positioning context
        "z-index": "1051", // Above modal (Bootstrap default is 1050)
    });

    // Apply inline styles to dropdown when opened
    select.on("select2:open", () => {
        $(".select2-dropdown").css({
            position: "absolute", // Force absolute positioning
            "z-index": "1051", // Ensure it stays above modal
            "min-width": "100%", // Match container width
            "max-width": "100%", // Prevent overflow
            "margin-top": "0", // Remove unwanted offset
        });
    });

    // Handle pre-selected values
    if (preSelectedValues) {
        select.val(preSelectedValues).trigger("change");
    }

    // Handle modal scroll and dynamic changes
    if ($dropdownParent) {
        const $modal = $dropdownParent.closest(".modal");

        // Reposition on scroll
        $modal.on("scroll", () => {
            if (select.select2("isOpen")) {
                select.select2("positionDropdown");
            }
        });

        // Refresh on modal show
        $modal.on("shown.bs.modal", () => {
            if ($selectElement.is(":visible")) {
                $selectElement.next(".select2-container").css("width", "100%"); // Force width recalculation
                select.trigger("change.select2");
            }
        });

        // Handle dynamic fields or visibility changes
        const observer = new MutationObserver(() => {
            if ($selectElement.is(":visible")) {
                $selectElement.next(".select2-container").css({
                    display: "block",
                    width: "100%",
                });
                if (select.select2("isOpen")) {
                    select.select2("close");
                    select.select2("open");
                }
            }
        });

        observer.observe($dropdownParent[0], {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ["style", "class"],
        });

        // Cleanup
        $modal.on("hidden.bs.modal", () => {
            observer.disconnect();
        });
    }

    return select;
};
