<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Portail d'inscription officiel des écoles publiques au Maroc.">
    <title>@yield('title', 'Portail Inscription Scolaire') - Lycée Qualifiant Mohamed El Kaghat</title>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- Icons CDN (Lucide) -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <!-- Moroccan Flag colors bar -->
    <div class="topbar"></div>
    
    <!-- Navigation Header -->
    <header class="main-header no-print">
        <div class="container header-container">
            <div class="logo-section">
                <!-- Fallback to text logo if image not present -->
                <div class="logo-text">
                    <span class="logo-title">Lycée Mohamed El Kaghat</span>
                    <span class="logo-subtitle">الثانوية التأهيلية محمد الكغاط - فاس</span>
                </div>
            </div>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="{{ route('home') }}" class="nav-link {{ Route::is('home') ? 'active' : '' }}">Accueil</a></li>
                    
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">Espace Admin</a></li>

                            {{-- Admin dropdown --}}
                            <li class="nav-dropdown {{ Route::is('admin.document_requests', 'admin.timetable', 'admin.class_assignments', 'admin.convocation.*', 'admin.absences.*', 'admin.grades.*') ? 'is-active' : '' }}">
                                <button type="button" class="nav-dropdown-trigger nav-link {{ Route::is('admin.document_requests', 'admin.timetable', 'admin.class_assignments', 'admin.convocation.*', 'admin.absences.*', 'admin.grades.*') ? 'active' : '' }}">
                                    Administration
                                    <i data-lucide="chevron-down" class="nav-dropdown-chevron" style="width:14px;height:14px;"></i>
                                </button>
                                <ul class="nav-dropdown-menu">
                                    <li>
                                        <a href="{{ route('admin.document_requests') }}" class="nav-dropdown-item {{ Route::is('admin.document_requests') ? 'active' : '' }}">
                                            <i data-lucide="file-text" style="width:15px;height:15px;"></i>
                                            Demandes de Documents
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.timetable') }}" class="nav-dropdown-item {{ Route::is('admin.timetable') ? 'active' : '' }}">
                                            <i data-lucide="calendar-days" style="width:15px;height:15px;"></i>
                                            Emploi du Temps
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.class_assignments') }}" class="nav-dropdown-item {{ Route::is('admin.class_assignments') ? 'active' : '' }}">
                                            <i data-lucide="users" style="width:15px;height:15px;"></i>
                                            Affectation Classes
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.convocation.index') }}" class="nav-dropdown-item {{ Route::is('admin.convocation.*') ? 'active' : '' }}">
                                            <i data-lucide="scroll-text" style="width:15px;height:15px;"></i>
                                            Convocations
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.grades.index') }}" class="nav-dropdown-item {{ Route::is('admin.grades.*') ? 'active' : '' }}">
                                            <i data-lucide="clipboard-list" style="width:15px;height:15px;"></i>
                                            Notes d'Examens
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.absences.index') }}" class="nav-dropdown-item {{ Route::is('admin.absences.*') ? 'active' : '' }}">
                                            <i data-lucide="user-x" style="width:15px;height:15px;"></i>
                                            Absences
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li><a href="{{ route('student.dashboard') }}" class="nav-link {{ Route::is('student.dashboard') ? 'active' : '' }}">Espace Étudiant</a></li>
                        @endif
                        
                        <li class="user-menu">
                            <span class="user-trigger">
                                <i data-lucide="user" style="width:16px;height:16px;"></i>
                                {{ Auth::user()->name }}
                            </span>
                        </li>
                        
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="nav-btn-secondary" style="border:none; cursor:pointer; font-size:0.95rem; padding:8px 16px;">Déconnexion</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="nav-link {{ Route::is('login') ? 'active' : '' }}">Se Connecter</a></li>
                        <li><a href="{{ route('register') }}" class="nav-btn">S'inscrire / Préinscription</a></li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="no-print">
        <div class="container footer-grid">
            <div class="footer-col">
                <h3>Lycée Mohamed El Kaghat</h3>
                <p>Établissement d'enseignement secondaire qualifiant public. Engagement pour la réussite, l'orientation et l'accompagnement de nos élèves vers un avenir prometteur.</p>
                <p>Ministère de l'Éducation Nationale, du Préscolaire et des Sports - Royaume du Maroc.</p>
            </div>
            <div class="footer-col">
                <h3>Liens Utiles</h3>
                <ul class="footer-links">
                    <li><a href="https://massarservice.men.gov.ma/moutamadris/" target="_blank">Espace Moutamadris (Massar)</a></li>
                    <li><a href="https://www.taalim.ma" target="_blank">Espace Taalim.ma</a></li>
                    <li><a href="http://www.tawjih.ma" target="_blank">Portail de l'Orientation</a></li>
                    <li><a href="#">Filières & Troncs Communs</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact</h3>
                <p><i data-lucide="map-pin" style="width:14px;height:14px;display:inline-block;margin-right:5px;vertical-align:middle;"></i> Av. de l'Unité, Quartier Al-Marj, Fès, Maroc</p>
                <p><i data-lucide="phone" style="width:14px;height:14px;display:inline-block;margin-right:5px;vertical-align:middle;"></i> +212 5 35 60 70 80</p>
                <p><i data-lucide="mail" style="width:14px;height:14px;display:inline-block;margin-right:5px;vertical-align:middle;"></i> contact@mohamedelkaghat.ma</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Lycée Qualifiant Mohamed El Kaghat - Tous droits réservés.</p>
        </div>
    </footer>

    {{-- ── Chatbox administrative flottante (no-print) ── --}}
    <div id="admin-chatbox-container" class="no-print" style="position:fixed; bottom:24px; right:24px; z-index:9999; font-family:'Inter', system-ui, -apple-system, sans-serif;">
        <!-- Trigger Button -->
        <button id="chatbox-trigger" style="width:60px; height:60px; border-radius:50%; background:linear-gradient(135deg, #006241, #008f58); border:none; color:white; cursor:pointer; box-shadow:0 8px 24px rgba(0,98,65,0.3); display:flex; align-items:center; justify-content:center; transition:all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); outline:none;">
            <i data-lucide="message-square" id="trigger-icon-chat" style="width:26px; height:26px; position:absolute; transition:all 0.3s;"></i>
            <i data-lucide="x" id="trigger-icon-close" style="width:26px; height:26px; position:absolute; opacity:0; transform:rotate(-90deg); transition:all 0.3s;"></i>
        </button>

        <!-- Chat Window -->
        <div id="chatbox-window" style="position:absolute; bottom:80px; right:0; width:380px; height:500px; background:rgba(255,255,255,0.96); backdrop-filter:blur(10px); border:1px solid rgba(0,0,0,0.08); border-radius:18px; box-shadow:0 12px 32px rgba(0,0,0,0.15); display:flex; flex-direction:column; opacity:0; transform:translateY(20px) scale(0.95); pointer-events:none; transition:all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); overflow:hidden;">
            <!-- Header -->
            <div style="background:linear-gradient(135deg, #006241, #004d33); padding:16px 20px; display:flex; align-items:center; gap:12px; color:white;">
                <div style="width:10px; height:10px; border-radius:50%; background:#22c55e; box-shadow:0 0 8px #22c55e;"></div>
                <div style="flex:1;">
                    <div style="font-weight:700; font-size:1rem; letter-spacing:0.3px;">Assistant El Kaghat</div>
                    <div style="font-size:0.75rem; color:rgba(255,255,255,0.75);">Démarches administratives</div>
                </div>
                <button id="chatbox-close-btn" style="background:transparent; border:none; color:white; cursor:pointer; padding:4px; opacity:0.8; transition:opacity 0.2s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.8">
                    <i data-lucide="minus" style="width:18px; height:18px;"></i>
                </button>
            </div>

            <!-- Messages Area -->
            <div id="chatbox-messages" style="flex:1; padding:20px; overflow-y:auto; display:flex; flex-direction:column; gap:14px; background:#f8fafc;">
                <!-- Welcome message -->
                <div class="chat-message assistant" style="display:flex; flex-direction:column; align-self:flex-start; max-width:85%;">
                    <div style="background:white; padding:12px 16px; border-radius:14px 14px 14px 4px; font-size:0.9rem; color:#1e293b; box-shadow:0 2px 4px rgba(0,0,0,0.02); border:1px solid rgba(0,0,0,0.04); line-height:1.45;">
                        Bonjour ! Je suis votre assistant académique. Je peux vous guider dans vos démarches d'inscription, le suivi de vos notes, vos absences ou vos demandes de documents scolaires. Que souhaitez-vous savoir ?
                    </div>
                    <span style="font-size:0.72rem; color:#94a3b8; margin-top:4px; margin-left:4px;">Assistant</span>
                </div>
            </div>

            <!-- Quick Suggestions -->
            <div style="padding:10px 16px; background:#f8fafc; border-top:1px solid rgba(0,0,0,0.03); display:flex; gap:8px; overflow-x:auto; white-space:nowrap; scrollbar-width:none;">
                <button class="chat-suggestion-btn" data-query="inscriptions" style="padding:6px 12px; border-radius:50px; background:#eefaf4; border:1px solid rgba(0,98,65,0.15); color:#006241; font-size:0.78rem; font-weight:600; cursor:pointer; transition:all 0.2s;">📝 Inscription</button>
                <button class="chat-suggestion-btn" data-query="mes notes" style="padding:6px 12px; border-radius:50px; background:#eefaf4; border:1px solid rgba(0,98,65,0.15); color:#006241; font-size:0.78rem; font-weight:600; cursor:pointer; transition:all 0.2s;">📊 Notes</button>
                <button class="chat-suggestion-btn" data-query="mes absences" style="padding:6px 12px; border-radius:50px; background:#eefaf4; border:1px solid rgba(0,98,65,0.15); color:#006241; font-size:0.78rem; font-weight:600; cursor:pointer; transition:all 0.2s;">📅 Absences</button>
                <button class="chat-suggestion-btn" data-query="demander un document" style="padding:6px 12px; border-radius:50px; background:#eefaf4; border:1px solid rgba(0,98,65,0.15); color:#006241; font-size:0.78rem; font-weight:600; cursor:pointer; transition:all 0.2s;">📄 Demander Document</button>
            </div>

            <!-- Input Area -->
            <div style="padding:12px 16px 16px 16px; background:white; border-top:1px solid rgba(0,0,0,0.05); display:flex; align-items:center; gap:8px;">
                <input type="text" id="chatbox-input" placeholder="Écrivez votre message..." style="flex:1; padding:10px 16px; border-radius:50px; border:1px solid #e2e8f0; font-size:0.9rem; outline:none; transition:border-color 0.2s;" />
                <button id="chatbox-send-btn" style="width:38px; height:38px; border-radius:50%; background:#006241; border:none; color:white; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background-color 0.2s;" onmouseover="this.style.background='#004d33'" onmouseout="this.style.background='#006241'">
                    <i data-lucide="send" style="width:16px; height:16px;"></i>
                </button>
            </div>
        </div>
    </div>

    <style>
    /* Suggestion Button Hover */
    .chat-suggestion-btn:hover {
        background: #006241 !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,98,65,0.1);
    }
    /* Scrollbar */
    #chatbox-messages::-webkit-scrollbar {
        width: 6px;
    }
    #chatbox-messages::-webkit-scrollbar-track {
        background: transparent;
    }
    #chatbox-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    /* Typing Indicator Dot Bounce */
    .typing-dot {
        width: 6px;
        height: 6px;
        background: #94a3b8;
        border-radius: 50%;
        display: inline-block;
        animation: typing-bounce 1.4s infinite ease-in-out both;
    }
    .typing-dot:nth-child(1) { animation-delay: -0.32s; }
    .typing-dot:nth-child(2) { animation-delay: -0.16s; }

    @keyframes typing-bounce {
        0%, 80%, 100% { transform: scale(0); }
        40% { transform: scale(1); }
    }

    /* Floating button animation */
    #chatbox-trigger:hover {
        transform: scale(1.08);
        box-shadow: 0 10px 28px rgba(0,98,65,0.4);
    }
    #chatbox-trigger:active {
        transform: scale(0.95);
    }

    /* Dynamic Entrance Keyframes */
    @keyframes message-pop {
        0% { opacity: 0; transform: translateY(8px) scale(0.95); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    </style>

    <script>
    (function () {
        const trigger = document.getElementById('chatbox-trigger');
        const windowEl = document.getElementById('chatbox-window');
        const closeBtn = document.getElementById('chatbox-close-btn');
        const sendBtn = document.getElementById('chatbox-send-btn');
        const input = document.getElementById('chatbox-input');
        const messagesContainer = document.getElementById('chatbox-messages');
        const triggerIconChat = document.getElementById('trigger-icon-chat');
        const triggerIconClose = document.getElementById('trigger-icon-close');
        const suggestions = document.querySelectorAll('.chat-suggestion-btn');

        let isOpen = false;

        function toggleChat(forceState) {
            isOpen = forceState !== undefined ? forceState : !isOpen;
            if (isOpen) {
                windowEl.style.opacity = '1';
                windowEl.style.transform = 'translateY(0) scale(1)';
                windowEl.style.pointerEvents = 'auto';
                triggerIconChat.style.opacity = '0';
                triggerIconChat.style.transform = 'rotate(90deg)';
                triggerIconClose.style.opacity = '1';
                triggerIconClose.style.transform = 'rotate(0deg)';
                input.focus();
            } else {
                windowEl.style.opacity = '0';
                windowEl.style.transform = 'translateY(20px) scale(0.95)';
                windowEl.style.pointerEvents = 'none';
                triggerIconChat.style.opacity = '1';
                triggerIconChat.style.transform = 'rotate(0deg)';
                triggerIconClose.style.opacity = '0';
                triggerIconClose.style.transform = 'rotate(-90deg)';
            }
        }

        trigger.addEventListener('click', () => toggleChat());
        closeBtn.addEventListener('click', () => toggleChat(false));

        suggestions.forEach(btn => {
            btn.addEventListener('click', () => {
                const query = btn.getAttribute('data-query');
                sendMessage(query);
            });
        });

        function sendMessage(text) {
            if (!text || text.trim() === '') return;

            appendMessage(text, 'user');
            input.value = '';

            const typingIndicator = showTypingIndicator();
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: text })
            })
            .then(response => {
                if (!response.ok) throw new Error('Erreur réseau');
                return response.json();
            })
            .then(data => {
                removeTypingIndicator(typingIndicator);
                appendMessage(data.reply, 'assistant');
            })
            .catch(error => {
                removeTypingIndicator(typingIndicator);
                appendMessage("Désolé, une erreur s'est produite lors de la connexion au serveur. Veuillez réessayer.", 'assistant');
                console.error(error);
            });
        }

        function appendMessage(text, sender) {
            const msgDiv = document.createElement('div');
            msgDiv.className = 'chat-message';
            msgDiv.style.display = 'flex';
            msgDiv.style.flexDirection = 'column';
            msgDiv.style.maxWidth = '85%';
            msgDiv.style.animation = 'message-pop 0.3s cubic-bezier(0.165, 0.84, 0.44, 1) forwards';

            if (sender === 'user') {
                msgDiv.style.alignSelf = 'flex-end';
                msgDiv.innerHTML = `
                    <div style="background:linear-gradient(135deg, #006241, #008f58); padding:12px 16px; border-radius:14px 14px 4px 14px; font-size:0.9rem; color:white; box-shadow:0 2px 4px rgba(0,98,65,0.1); line-height:1.45; word-break:break-word;">
                        ${escapeHTML(text)}
                    </div>
                    <span style="font-size:0.72rem; color:#94a3b8; margin-top:4px; margin-right:4px; text-align:right;">Vous</span>
                `;
            } else {
                msgDiv.style.alignSelf = 'flex-start';
                
                // Format line breaks and double asterisks for bolding
                let formattedText = escapeHTML(text)
                    .replace(/\n/g, '<br>')
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/-\s\*\*(.*?)\*\*/g, '• <strong>$1</strong>')
                    .replace(/-\s(.*?)/g, '• $1');

                msgDiv.innerHTML = `
                    <div style="background:white; padding:12px 16px; border-radius:14px 14px 14px 4px; font-size:0.9rem; color:#1e293b; box-shadow:0 2px 4px rgba(0,0,0,0.02); border:1px solid rgba(0,0,0,0.04); line-height:1.45; word-break:break-word;">
                        ${formattedText}
                    </div>
                    <span style="font-size:0.72rem; color:#94a3b8; margin-top:4px; margin-left:4px;">Assistant</span>
                `;
            }

            messagesContainer.appendChild(msgDiv);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function showTypingIndicator() {
            const indicator = document.createElement('div');
            indicator.id = 'typing-indicator';
            indicator.style.display = 'flex';
            indicator.style.flexDirection = 'column';
            indicator.style.alignSelf = 'flex-start';
            indicator.style.maxWidth = '85%';
            indicator.style.animation = 'message-pop 0.3s cubic-bezier(0.165, 0.84, 0.44, 1) forwards';
            indicator.innerHTML = `
                <div style="background:white; padding:12px 16px; border-radius:14px 14px 14px 4px; box-shadow:0 2px 4px rgba(0,0,0,0.02); border:1px solid rgba(0,0,0,0.04); display:flex; gap:4px; align-items:center;">
                    <span class="typing-dot"></span>
                    <span class="typing-dot"></span>
                    <span class="typing-dot"></span>
                </div>
            `;
            messagesContainer.appendChild(indicator);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            return indicator;
        }

        function removeTypingIndicator(indicator) {
            if (indicator && indicator.parentNode) {
                indicator.parentNode.removeChild(indicator);
            }
        }

        function escapeHTML(str) {
            return str.replace(/[&<>'"]/g, 
                tag => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    "'": '&#39;',
                    '"': '&quot;'
                }[tag] || tag)
            );
        }

        sendBtn.addEventListener('click', () => sendMessage(input.value));
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                sendMessage(input.value);
            }
        });

        // Initialize dynamic Lucide icons for trigger open/close buttons
        if (window.lucide) {
            window.lucide.createIcons();
        }
    })();
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const dropdowns = document.querySelectorAll('.nav-dropdown');
        
        dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('.nav-dropdown-trigger');
            if (trigger) {
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    // Close all other dropdowns
                    dropdowns.forEach(otherDropdown => {
                        if (otherDropdown !== dropdown) {
                            otherDropdown.classList.remove('open');
                        }
                    });
                    dropdown.classList.toggle('open');
                });
            }
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            dropdowns.forEach(dropdown => {
                if (!dropdown.contains(e.target)) {
                    dropdown.classList.remove('open');
                }
            });
        });
    });
    </script>

    @yield('scripts')
</body>
</html>
