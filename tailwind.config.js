/*
 * PayTrack uses TWO deliberate design systems:
 * - `navy` tokens: HR/Admin console (Login, Dashboard, Employees, Attendance, Payroll, Settings)
 * - `portal` tokens: Employee Portal (Employee Dashboard, My Attendance, My Payslips, Leave Requests, My Profile)
 * This is intentional brand separation between the admin tool and the employee-facing experience. 
 * Do not mix `ui.*` (navy) components into portal pages or `portal.*` components into HR pages.
 */
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                navy: {
                    DEFAULT: '#1E2A5E',
                    dark: '#141D45',
                    light: '#2C3B7D',
                },
                portal: {
                    DEFAULT: '#6366F1', // Indigo 500
                    dark: '#4F46E5',    // Indigo 600
                    light: '#818CF8',   // Indigo 400
                    tint: '#EEF2FF',    // Indigo 50
                },
            },
            backgroundImage: {
                'portal-gradient': 'linear-gradient(135deg, #7C3AED 0%, #4F46E5 100%)',
            },
            fontFamily: {
                sans: ['Google Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                card: '0 1px 2px rgba(16,24,40,0.04), 0 4px 12px rgba(16,24,40,0.06)',
            },
        },
    },

    plugins: [forms],
};
