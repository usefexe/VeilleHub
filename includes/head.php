<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tableau de bord — EduTrack</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',

            theme: {
                extend: {

                    colors: {
                        'primary': '#4F46E5',
                        'on-primary': '#FFFFFF',
                        'primary-hover': '#4338CA',
                        'primary-container': '#EEF2FF',
                        'on-primary-container': '#3730A3',

                        'secondary': '#64748B',
                        'on-secondary': '#FFFFFF',
                        'secondary-container': '#F1F5F9',
                        'on-secondary-container': '#334155',

                        'background': '#F8FAFC',
                        'on-background': '#0F172A',

                        'surface': '#FFFFFF',
                        'on-surface': '#0F172A',
                        'surface-subtle': '#F1F5F9',
                        'surface-hover': '#F8FAFC',
                        'on-surface-variant': '#475569',

                        'outline': '#CBD5E1',
                        'outline-variant': '#E2E8F0',

                        'success': '#15803D',
                        'on-success': '#FFFFFF',
                        'success-container': '#DCFCE7',
                        'on-success-container': '#166534',

                        'warning': '#B45309',
                        'on-warning': '#FFFFFF',
                        'warning-container': '#FEF3C7',
                        'on-warning-container': '#92400E',

                        'danger': '#DC2626',
                        'on-danger': '#FFFFFF',
                        'danger-container': '#FEE2E2',
                        'on-danger-container': '#991B1B',
                    },

                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '8px',
                        'md': '12px',
                        'lg': '16px',
                        'full': '9999px',
                    },

                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '24px',
                        'page-margin': '24px',
                    },

                    fontFamily: {
                        'headline': ['Inter', 'sans-serif'],
                        'title': ['Inter', 'sans-serif'],
                        'body': ['Inter', 'sans-serif'],
                        'label': ['Inter', 'sans-serif'],
                    },

                    fontSize: {
                        'headline-lg': [
                            '24px',
                            {
                                lineHeight: '32px',
                                letterSpacing: '-0.4px',
                                fontWeight: '700'
                            }
                        ],

                        'headline-md': [
                            '20px',
                            {
                                lineHeight: '28px',
                                letterSpacing: '-0.2px',
                                fontWeight: '600'
                            }
                        ],

                        'headline-sm': [
                            '18px',
                            {
                                lineHeight: '26px',
                                letterSpacing: '-0.1px',
                                fontWeight: '600'
                            }
                        ],

                        'title-md': [
                            '16px',
                            {
                                lineHeight: '24px',
                                fontWeight: '600'
                            }
                        ],

                        'title-sm': [
                            '14px',
                            {
                                lineHeight: '20px',
                                fontWeight: '600'
                            }
                        ],

                        'body-md': [
                            '14px',
                            {
                                lineHeight: '20px',
                                fontWeight: '400'
                            }
                        ],

                        'body-sm': [
                            '13px',
                            {
                                lineHeight: '18px',
                                fontWeight: '400'
                            }
                        ],

                        'label-lg': [
                            '14px',
                            {
                                lineHeight: '20px',
                                fontWeight: '500'
                            }
                        ],

                        'label-md': [
                            '12px',
                            {
                                lineHeight: '16px',
                                letterSpacing: '0.2px',
                                fontWeight: '500'
                            }
                        ],

                        'label-sm': [
                            '12px',
                            {
                                lineHeight: '16px',
                                letterSpacing: '0.3px',
                                fontWeight: '500'
                            }
                        ],
                    },

                    transitionDuration: {
                        'state-change': '150ms',
                        'surface-enter': '200ms',
                    },

                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                        'surface-enter': 'ease-out',
                    }
                }
            }
        };
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        [hidden] {
            display: none !important;
        }
    </style>

</head>