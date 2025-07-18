
export function useFontSettings(fontSettings) {

    // Utility function to generate font styles based on settings
    const generateStyles = () => {
        const bodySettings = fontSettings['body']?.typography?.value || {};
        const anchorSettings = fontSettings['a']?.typography?.value || {};
        const paragraphSettings = fontSettings['p']?.typography?.value || {};

        const headingStyles = {};
        for (let i = 1; i <= 6; i++) {
            const heading = `h${i}`;
            const headingSettings = fontSettings[heading]?.typography?.value || {};

            headingStyles[`--${heading}-font-family`] = headingSettings.family || 'default-heading-font';
            headingStyles[`--${heading}-font-size`] = headingSettings.size?.size ? `${headingSettings.size.size}${headingSettings.size.unit}` : `${32 - (i * 2)}px`; // Decrease size progressively
            headingStyles[`--${heading}-font-weight`] = headingSettings.weight || 'bold';
            headingStyles[`--${heading}-line-height`] = headingSettings.line_height?.size ? `${headingSettings.line_height.size}${headingSettings.line_height.unit}` : '1.2';
            headingStyles[`--${heading}-color`] = fontSettings[heading]?.text_color?.value || '#000';
        }

        return {
            '--body-font-family': bodySettings.family || 'default-body-font',
            '--body-font-size': bodySettings.size?.size ? `${bodySettings.size.size}${bodySettings.size.unit}` : '16px',
            '--body-line-height': bodySettings.line_height?.size ? `${bodySettings.line_height.size}${bodySettings.line_height.unit}` : '1.5',
            '--body-color': fontSettings['body']?.text_color?.value || '#000',


            '--a-font-family': anchorSettings.family || 'default-anchor-font',
            '--a-font-size': anchorSettings.size?.size ? `${anchorSettings.size.size}${anchorSettings.size.unit}` : 'inherit',
            '--a-font-weight': anchorSettings.weight || 'inherit',
            '--a-color': fontSettings['a']?.text_color?.value || '#007BFF',
            '--a-text-decoration': anchorSettings.decoration || 'underline',

            '--p-font-family': paragraphSettings.family || 'default-anchor-font',
            '--p-font-size': paragraphSettings.size?.size ? `${paragraphSettings.size.size}${paragraphSettings.size.unit}` : 'inherit',
            '--p-font-weight': paragraphSettings.weight || 'inherit',
            '--p-color': fontSettings['a']?.text_color?.value || '#007BFF',

            ...headingStyles
        };
    };

    const styles = generateStyles();

    return {
        styles,
    };
}
