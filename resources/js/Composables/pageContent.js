import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Admin-editable page copy (admin > Content > Pages). Values are plain text:
 * they are always escaped, and only the markup below is turned into HTML.
 *
 *   *words*   → <em>words</em> (the pink words of a two-tone heading)
 *   new line  → <br>
 */

const ESCAPES = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
};

export const escapeHtml = (text) =>
    String(text ?? '').replace(/[&<>"']/g, (char) => ESCAPES[char]);

/**
 * Safe HTML for v-html. emClass / breakClass come from our components, never from admins.
 */
export function emphasize(text, { emClass = null, breakClass = null } = {}) {
    const em = emClass ? `<em class="${emClass}">` : '<em>';
    const br = breakClass ? `<br class="${breakClass}">` : '<br>';

    return escapeHtml(String(text ?? '').trim())
        .replace(/\*([^*\n]+)\*/g, `${em}$1</em>`)
        .replace(/\r?\n/g, br);
}

/** Split text into paragraphs at empty lines. */
export const paragraphs = (text) =>
    String(text ?? '')
        .split(/\r?\n\s*\r?\n/)
        .map((paragraph) => paragraph.trim())
        .filter(Boolean);

/** Replace :placeholders ("Get :badge off") with values; unknown ones stay as typed. */
export const fill = (text, values) =>
    String(text ?? '').replace(/:(\w+)/g, (match, key) =>
        key in values ? String(values[key]) : match,
    );

/** Admin links are site paths ("/team") or full https:// addresses (opened as plain links). */
export const isExternal = (link) => /^https?:\/\//i.test(String(link ?? ''));

/** The current page's `content` prop (group page_<name>). */
export function usePageContent() {
    const page = usePage();
    return computed(() => page.props.content ?? {});
}

/** A section repeated on several pages (shared group block_<name>). */
export function useBlock(name) {
    const page = usePage();
    return computed(() => page.props.site?.[`block_${name}`] ?? {});
}
