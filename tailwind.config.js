/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // Editor-like dark theme colors
        'editor': {
          'bg': '#1e1e1e',
          'sidebar': '#252526',
          'active': '#2d2d2d',
          'border': '#3c3c3c',
          'text': '#d4d4d4',
          'comment': '#6a9955',
          'string': '#ce9178',
          'number': '#b5cea8',
          'keyword': '#569cd6',
          'function': '#dcdcaa',
          'variable': '#9cdcfe',
          'selection': '#264f78',
        },
      },
      backgroundColor: {
        'editor': 'var(--editor-bg)',
        'editor-sidebar': 'var(--editor-sidebar)',
        'editor-active': 'var(--editor-active)',
      },
      textColor: {
        'editor': 'var(--editor-text)',
        'editor-comment': 'var(--editor-comment)',
        'editor-string': 'var(--editor-string)',
      },
      borderColor: {
        'editor': 'var(--editor-border)',
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
  ],
}
