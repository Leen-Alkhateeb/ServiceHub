(() => {
    const root = document.querySelector('[data-sallouh]');
    if (!root) return;

    const mascot = root.querySelector('[data-sallouh-mascot]');
    const svg = root.querySelector('[data-sallouh-svg]');
    const bubble = root.querySelector('[data-sallouh-bubble]');
    const openButton = root.querySelector('[data-sallouh-open]');
    const panel = root.querySelector('[data-sallouh-chat]');
    const messages = root.querySelector('[data-sallouh-messages]');
    const greeting = messages.firstElementChild;
    const typing = root.querySelector('[data-sallouh-typing]');
    const form = root.querySelector('[data-sallouh-form]');
    const input = form.elements.problem;
    const sendButton = form.querySelector('button[type="submit"]');
    const resetButton = root.querySelector('[data-sallouh-reset]');
    const history = [];
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // [state, message] — first one is the greeting
    const acts = [
        ['wave', 'أنا صلّوح، بدك مساعدة؟'],
        ['think', 'عندك عطل؟ احكيلي وأنا بفكّر معك'],
        ['inspect', 'مش لازم تعرف اسم الخدمة… احكيلي بكلامك وأنا بفحص'],
        ['heart', 'كل فنيين صلّحها معتمدين من الإدارة'],
        ['confused', 'بفهم عليك حتى لو كتبت بالعامية'],
        ['success', 'جرّب تكتب: الحنفية بتنقّط'],
    ];
    const MAX_MESSAGES = 5;
    const MESSAGE_DURATION = 5000;
    const MESSAGE_INTERVAL = 30000;
    let shown = 0;
    let index = 0;
    let idleTimer = null;
    let bubbleTimer = null;
    let walkAnimation = null;
    let busy = false;

    function setState(state) {
        svg.dataset.state = 'none';
        requestAnimationFrame(() => requestAnimationFrame(() => {
            svg.dataset.state = state;
        }));
    }

    function say(text, duration = 0) {
        clearTimeout(bubbleTimer);
        bubble.classList.remove('is-visible');
        if (!text || !panel.hidden) return;
        bubbleTimer = setTimeout(() => {
            bubble.textContent = text;
            bubble.classList.add('is-visible');
            if (duration) {
                bubbleTimer = setTimeout(() => {
                    say('');
                    setState('idle');
                }, duration);
            }
        }, 200);
    }

    function playAct(i) {
        const [state, message] = acts[i];
        setState(state);
        say(message, MESSAGE_DURATION);
        shown++;
    }

    function stopIdle() {
        clearInterval(idleTimer);
    }

    function startIdle() {
        stopIdle();
        if (!panel.hidden || root.hidden) return;
        idleTimer = setInterval(() => {
            if (busy || document.hidden) return;
            if (shown >= MAX_MESSAGES) {
                stopIdle();
                say('');
                setState('idle');
                return;
            }
            index++;
            playAct(index);
        }, MESSAGE_INTERVAL);
    }

    function walkIn() {
        if (reduceMotion) {
            playAct(0);
            startIdle();
            return;
        }
        svg.dataset.state = 'walk';
        walkAnimation = mascot.animate(
            [
                { transform: 'translate(-48px, 12px)', opacity: 0 },
                { transform: 'translate(0, 0)', opacity: 1 },
            ],
            { duration: 650, easing: 'ease-out' },
        );
        walkAnimation.onfinish = () => {
            playAct(0);
            startIdle();
        };
    }

    setInterval(() => {
        if (svg.dataset.state === 'walk') return;
        svg.classList.add('is-blinking');
        setTimeout(() => svg.classList.remove('is-blinking'), 130);
    }, 4300);

    function closeChat() {
        panel.hidden = true;
        bubble.hidden = false;
        openButton.setAttribute('aria-expanded', 'false');
        setState('idle');
        startIdle();
        openButton.focus();
    }

    openButton.addEventListener('click', () => {
        if (!panel.hidden) {
            closeChat();
            return;
        }
        panel.hidden = false;
        bubble.hidden = true;
        openButton.setAttribute('aria-expanded', 'true');
        stopIdle();
        say('');
        if (walkAnimation?.playState === 'running') walkAnimation.cancel();
        setState(sendButton.disabled ? 'think' : 'idle');
        messages.scrollTop = messages.scrollHeight;
        input.focus();
    });
    root.querySelector('[data-sallouh-close]').addEventListener('click', closeChat);
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || panel.hidden || root.hidden) return;
        event.preventDefault();
        closeChat();
    });

    function setFollowUp(active) {
        input.placeholder = active ? 'اكتب التفاصيل المطلوبة هون' : 'احكيلي شو العطل';
        input.setAttribute('aria-label', active ? 'تفاصيل إضافية عن المشكلة' : 'وصف المشكلة');
    }

    function addMessage(text, type = 'bot') {
        const item = document.createElement('li');
        item.className = 'sallouh__message';
        item.dataset.type = type;
        item.textContent = text;
        messages.append(item);
        return item;
    }

    function addLink(group, text, url) {
        if (!url) return;
        const link = document.createElement('a');
        link.className = 'btn btn-yellow btn-sm';
        link.href = url;
        link.textContent = text;
        group.append(link);
    }

    function renderReply(body) {
        const item = addMessage(body.message, body.status === 'urgent' ? 'urgent' : 'bot');
        if (body.status !== 'match' && body.status !== 'options') return;

        const group = document.createElement('div');
        group.className = 'sallouh__chips';
        if (body.status === 'match') {
            addLink(item, 'عرض الفنيين', body.category_url);
            for (const name of body.available_services ?? []) {
                const chip = document.createElement('span');
                chip.className = 'sallouh__service';
                chip.textContent = name;
                group.append(chip);
            }
        } else {
            for (const option of body.category_options ?? []) {
                addLink(group, option.name, option.url);
            }
            addLink(group, 'تصفّح أقسام الصيانة', body.browse_url);
        }
        if (group.childElementCount) item.append(group);
    }

    resetButton.addEventListener('click', () => {
        form.reset();
        history.length = 0;
        messages.replaceChildren(greeting);
        resetButton.hidden = true;
        setFollowUp(false);
        setState('idle');
        input.focus();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const problem = input.value.trim();
        if (!problem || sendButton.disabled) return;

        const data = new FormData(form);
        data.set('problem', problem);
        history.forEach((turn, index) => {
            data.set(`history[${index}][problem]`, turn.problem);
            data.set(`history[${index}][question]`, turn.question);
            data.set(`history[${index}][question_text]`, turn.message);
        });

        addMessage(problem, 'user');
        resetButton.hidden = false;
        input.value = '';
        input.readOnly = true;
        sendButton.disabled = true;
        resetButton.disabled = true;
        typing.hidden = false;
        messages.scrollTop = messages.scrollHeight;
        setState('think');
        const inspectTimer = setTimeout(() => {
            if (!panel.hidden) setState('inspect');
        }, 3000);

        try {
            const response = await fetch(root.dataset.assistantUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': data.get('_token'),
                },
                body: data,
            });
            if (response.status === 429) {
                addMessage('صلّوح مشغول هلأ، جرّب بعد دقيقة');
                if (!panel.hidden) setState('error');
                return;
            }
            if (!response.ok) throw new Error('Assistant request failed');

            const body = await response.json();
            renderReply(body);
            if (body.status === 'clarify') {
                history.push({ problem, question: body.question, message: body.message });
            } else {
                history.length = 0;
            }
            setFollowUp(body.status === 'clarify');
            const states = {
                match: 'success',
                clarify: 'confused',
                options: 'confused',
                outside_scope: 'out',
                urgent: 'alert',
            };
            if (!panel.hidden) setState(states[body.status] ?? 'idle');
        } catch {
            addMessage('في مشكلة مؤقتة، جرّب كمان شوي');
            if (!panel.hidden) setState('error');
        } finally {
            clearTimeout(inspectTimer);
            input.readOnly = false;
            sendButton.disabled = false;
            resetButton.disabled = false;
            typing.hidden = true;
            if (!panel.hidden) {
                messages.scrollTop = messages.scrollHeight;
                if (document.activeElement === document.body) input.focus();
            }
        }
    });

    // Used by the assistant code (Task 3)
    window.Sallouh = {
        setState(state, message = '') {
            busy = state !== 'idle';
            stopIdle();
            setState(state);
            say(message);
        },
    };

    if (document.body.dataset.page === 'index') {
        walkIn();
    } else {
        startIdle();
    }
})();
