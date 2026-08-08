@props(['name'])

@switch($name)
    @case('app')
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="6" y="2" width="12" height="20" rx="2.5" stroke="currentColor" stroke-width="1.7" />
            <circle cx="12" cy="18" r="0.9" fill="currentColor" />
            <path d="M9.5 5H14.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
        </svg>
    @break

    @case('register-plus')
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="9.5" cy="8" r="3.3" stroke="currentColor" stroke-width="1.7" />
            <path d="M3.5 20c0-3.6 2.7-6 6-6s6 2.4 6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
            <path d="M18.5 8.5V13.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
            <path d="M16 11H21" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
        </svg>
    @break

    @case('register-minus')
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="9.5" cy="8" r="3.3" stroke="currentColor" stroke-width="1.7" />
            <path d="M3.5 20c0-3.6 2.7-6 6-6s6 2.4 6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
            <path d="M16 11H21" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
        </svg>
    @break

    @case('whatsapp')
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M12 3C7.3 3 3.5 6.8 3.5 11.5c0 1.6.4 3.1 1.2 4.4L3.5 20l4.2-1.1c1.3.7 2.8 1.1 4.3 1.1 4.7 0 8.5-3.8 8.5-8.5S16.7 3 12 3Z"
                stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
            <path
                d="M8.9 8.6c.2-.5.4-.5.7-.5h.5c.2 0 .4 0 .6.5.2.5.7 1.6.7 1.7.1.1.1.3 0 .4-.1.2-.1.3-.3.4-.1.2-.3.3-.4.5-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.4 2.4 1.5.3.1.5.1.7-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1.2.1 1.5.7 1.8.9.3.1.4.2.5.3.1.2.1.9-.2 1.7-.3.8-1.7 1.5-2.3 1.6-.6.1-1.3.1-2.1-.1-.5-.1-1.1-.3-1.9-.7-3.3-1.4-5.4-4.8-5.6-5-.2-.2-1.3-1.7-1.3-3.3 0-1.6.8-2.3 1.1-2.7Z"
                fill="currentColor" />
        </svg>
    @break

    @case('instagram')
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="3.5" y="3.5" width="17" height="17" rx="5" stroke="currentColor" stroke-width="1.7" />
            <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.7" />
            <circle cx="17.2" cy="6.8" r="1.1" fill="currentColor" />
        </svg>
    @break

    @case('tiktok')
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 3v10.8a2.9 2.9 0 1 1-2.4-2.85" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                stroke-linejoin="round" />
            <path d="M14 3c.3 2.1 1.8 3.7 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    @break

    @case('facebook')
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M14.5 21v-7.2h2.4l.4-2.8h-2.8V9.2c0-.8.2-1.4 1.4-1.4h1.5V5.3c-.3 0-1.1-.1-2.1-.1-2.1 0-3.5 1.3-3.5 3.6v2.1H9.4v2.8h2.4V21"
                stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round" />
        </svg>
    @break
@endswitch
