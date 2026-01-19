/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.js",
  ],
  safelist: [
    // Responsive breakpoints
    { pattern: /^(sm|md|lg|xl|2xl):/ },
    // Colors - Background
    { pattern: /^bg-(blue|sky|green|red|purple|gray|slate|white)-(50|100|200|300|400|500|600|700|800|900)$/ },
    // Colors - Text
    { pattern: /^text-(blue|sky|green|red|purple|gray|slate|white|violet)-(50|100|200|300|400|500|600|700|800|900)$/ },
    // Colors - Border
    { pattern: /^border-(blue|gray|green|red)-(200|300|500|600)$/ },
    // Sizing - responsive
    { pattern: /^(sm|md|lg|xl):?(w|h|max-w|min-w|min-h)-(full|\d+|px|\[.+\])$/ },
    // Padding & Margin - responsive
    { pattern: /^(sm|md|lg|xl):(p|px|py|m|mx|my|mb|mt|mr|ml|pt|pb|pr|pl|gap)-(0|1|2|3|4|5|6|8|10|12|15|16|20|24|30)$/ },
    // Flex & Grid - responsive
    { pattern: /^(sm|md|lg|xl):(flex|grid|inline-flex|inline-grid|flex-col|flex-row|flex-wrap)$/ },
    { pattern: /^(sm|md|lg|xl):(grid-cols|items|justify|gap)-(1|2|3|4|5|6|8|center|start|end|between|around)$/ },
    // Display - responsive
    { pattern: /^(sm|md|lg|xl):(block|inline|hidden|flex|grid)$/ },
    // Border Radius
    { pattern: /^rounded-(none|sm|base|md|lg|xl|2xl|3xl|full|\[.+\])$/ },
    // Shadow
    { pattern: /^shadow-(sm|base|md|lg|xl|2xl|none)$/ },
    // Hover, Focus, Active
    { pattern: /^(hover|focus|active|group-hover):/ },
    // Transitions
    { pattern: /^(transition|duration|ease)-(none|all|colors|opacity|transform|\d+|linear|in|out|in-out)$/ },
    // Font
    { pattern: /^font-(thin|extralight|light|normal|medium|semibold|bold|extrabold|black)$/ },
    { pattern: /^text-(xs|sm|base|lg|xl|2xl|3xl|4xl)$/ },
    // Line Height
    { pattern: /^leading-(tight|snug|normal|relaxed|loose)$/ },
    // Positioning
    { pattern: /^(absolute|relative|fixed|sticky)$/ },
    { pattern: /^(top|bottom|left|right|inset)-(0|1|2|4|8|16)$/ },
    // Z-Index
    { pattern: /^z-(0|10|20|30|40|50)$/ },
    // Opacity
    { pattern: /^opacity-(0|5|10|25|50|75|100)$/ },
    // Cursor
    { pattern: /^cursor-(auto|default|pointer|wait)$/ },
    // Other utilities
    'no-underline', 'whitespace-nowrap', 'font-mono', 'resize-none', 'outline-none',
    'overflow-hidden', 'overflow-auto', 'overflow-x-auto', 'overflow-y-auto',
    'sticky', 'flex-wrap', 'flex-nowrap', 'flex-col', 'flex-row',
    'flex-1', 'flex-shrink', 'flex-shrink-0',
    // Responsive padding/margin for containers
    'sm:p-4', 'sm:p-6', 'md:p-6', 'md:p-8', 'lg:p-8',
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
