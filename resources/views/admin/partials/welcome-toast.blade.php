{{--
    Welcome toast + voice announcement partial.
    Already included in admin.layouts.app (resources/views/admin/layouts/app.blade.php)
    right before the closing </body> tag.

    It only shows/speaks when session('login_success') was flashed
    right after a successful login (see LoginController@login).
    Because it's a flash value, it disappears automatically after
    the next page load — so it only fires once, right after login.
--}}
@if (session('login_success'))
    @php
        $isSuperAdmin = false;
        $adminName = '';
        if (auth('admin')->check()) {
            $adminName = auth('admin')->user()->name;
            $isSuperAdmin = auth('admin')->user()->hasRole('super-admin') ?? false;
        }
    @endphp

    <style>
        #welcome-toast {
            position: fixed;
            top: 24px;
            right: 24px;
            max-width: 320px;
            background: #FFFFFF;
            border-left: 4px solid #fe8d59;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(11, 46, 44, .2);
            padding: 16px 18px;
            transform: translateX(120%);
            transition: transform .35s ease;
            z-index: 99999;
            font-family: 'Source Sans Pro', sans-serif;
        }

        #welcome-toast.show {
            transform: translateX(0);
        }

        #welcome-toast strong {
            display: block;
            color: #001f3f;
            margin-bottom: 2px;
        }

        #welcome-toast span {
            font-size: .88rem;
            color: #5C7378;
        }
    </style>

    <div id="welcome-toast" data-super-admin="{{ $isSuperAdmin ? '1' : '0' }}" data-admin-name="{{ $adminName }}">
        @if ($isSuperAdmin)
            <strong>স্বাগতম, সুপার অ্যাডমিন</strong>
            <span>আপনার পূর্ণ নিয়ন্ত্রণ অ্যাক্সেস সক্রিয় আছে।</span>
        @else
            <strong>Welcome back, {{ $adminName }}</strong>
            <span>আপনি সফলভাবে লগইন করেছেন।</span>
        @endif
    </div>

    <script>
        (function() {
            let voicesReady = false;
            let speechQueue = [];

            function doSpeak(text, lang) {
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = lang;
                utterance.rate = 1;
                utterance.pitch = 1;
                utterance.onerror = function(e) {
                    console.warn('Speech error:', e.error);
                };
                window.speechSynthesis.speak(utterance);
            }

            function speak(text, lang) {
                if (!('speechSynthesis' in window)) {
                    console.warn('speechSynthesis not supported in this browser.');
                    return;
                }
                if (voicesReady || window.speechSynthesis.getVoices().length > 0) {
                    doSpeak(text, lang);
                } else {
                    speechQueue.push({
                        text: text,
                        lang: lang
                    });
                }
            }

            if ('speechSynthesis' in window) {
                window.speechSynthesis.onvoiceschanged = function() {
                    voicesReady = true;
                    speechQueue.forEach(function(item) {
                        doSpeak(item.text, item.lang);
                    });
                    speechQueue = [];
                };
            }

            document.addEventListener('DOMContentLoaded', function() {
                const toast = document.getElementById('welcome-toast');
                if (!toast) return;

                requestAnimationFrame(function() {
                    toast.classList.add('show');
                });
                setTimeout(function() {
                    toast.classList.remove('show');
                }, 4500);

                const isSuperAdmin = toast.dataset.superAdmin === '1';
                const adminName = toast.dataset.adminName || '';

                setTimeout(function() {
                    if (isSuperAdmin) {
                        speak('Welcome, Super Admin.', 'en-US');
                    } else {
                        speak('Login successful. Welcome' + (adminName ? ', ' + adminName : '') + '.',
                            'en-US');
                    }
                }, 300);
            });
        })();
    </script>
@endif
