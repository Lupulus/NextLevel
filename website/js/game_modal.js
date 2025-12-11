// Modal Jeux réutilisable: chargement des détails et commentaires via AJAX
(function () {
  const overlay = document.getElementById('siteGameModalOverlay');
  const modal = document.getElementById('siteGameModal');
  const left = document.getElementById('gameModalLeft');
  const right = document.getElementById('gameModalRight');
  const closeBtn = modal ? modal.querySelector('.game-modal__close') : null;
  const headerTitleEl = document.getElementById('gameModalTitle');
  const BASE = (typeof window !== 'undefined' && window.NL_BASE_PATH) ? window.NL_BASE_PATH : '';
  // Configuration et utilitaires pour les commentaires
  const MAX_COMMENT_CHARS = 300;
  // Liste de vulgarités externalisée et patterns compilés
  let PROFANITY_PATTERNS = [];
  const PROFANITY_DEFAULT = ['con','connard','pute','merde','fdp','salope','batard','encule','abruti','idiot','imbecile'];

  function escapeRegExp(s) {
    return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }

  function normalizeText(str) {
    return String(str)
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .toLowerCase();
  }

  function compileProfanityPatterns(words) {
    const normWords = words
      .filter(Boolean)
      .map(w => normalizeText(w));
    PROFANITY_PATTERNS = normWords.map((w) => {
      // Autoriser des séparateurs non alphabétiques entre chaque lettre (ex: "me*rde", "mer_de", "m-e-r-d-e")
      const pattern = w.split('').map(ch => escapeRegExp(ch)).join('[^a-z]*');
      return new RegExp(pattern, 'i');
    });
  }

  async function loadProfanityList() {
    try {
      const res = await fetch(`${BASE}config/profanity.json`, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) throw new Error('HTTP error');
      const data = await res.json();
      const words = Array.isArray(data) ? data : (Array.isArray(data.words) ? data.words : PROFANITY_DEFAULT);
      compileProfanityPatterns(words && words.length ? words : PROFANITY_DEFAULT);
    } catch (_) {
      // Fallback si le chargement échoue
      compileProfanityPatterns(PROFANITY_DEFAULT);
    }
  }

  // Charger la liste dès l'initialisation
  loadProfanityList();

  function stripTags(html) {
    const div = document.createElement('div');
    div.innerHTML = html;
    return (div.textContent || div.innerText || '').trim();
  }

  function containsProfanity(text) {
    const normalized = normalizeText(text);
    return PROFANITY_PATTERNS.some((re) => re.test(normalized));
  }

  function sanitizeHtml(inputHtml) {
    const temp = document.createElement('div');
    temp.innerHTML = inputHtml;
    // Autoriser les balises de mise en forme et les conteneurs de bloc courants
    const allowed = new Set(['b','strong','i','em','u','br','p','div','span']);

    function traverse(node) {
      const children = Array.from(node.childNodes);
      for (const child of children) {
        if (child.nodeType === Node.ELEMENT_NODE) {
          const tag = child.tagName.toLowerCase();
          if (allowed.has(tag)) {
            // Supprimer tous les attributs pour éviter les styles injectés
            [...child.attributes].forEach(attr => child.removeAttribute(attr.name));
            traverse(child);
          } else {
            // Déballer l'élément non autorisé en conservant ses enfants et leur structure
            traverse(child);
            const parent = child.parentNode;
            while (child.firstChild) {
              parent.insertBefore(child.firstChild, child);
            }
            parent.removeChild(child);
          }
        }
        // Les noeuds texte sont conservés tels quels
      }
    }

    traverse(temp);

    // Normaliser les conteneurs vides en sauts de ligne pour garder les retours
    Array.from(temp.querySelectorAll('div, p')).forEach(el => {
      const hasContent = (el.textContent && el.textContent.trim().length > 0) || el.querySelector('br');
      if (!hasContent) {
        const br = document.createElement('br');
        el.parentNode.replaceChild(br, el);
      }
    });

    return temp.innerHTML;
  }

  if (!overlay || !modal || !left || !right) {
    // Modal non présent sur la page
    return;
  }

  function openModal() {
    overlay.hidden = false;
    modal.hidden = false;
    document.body.classList.add('no-scroll');
  }

  function closeModal() {
    overlay.hidden = true;
    modal.hidden = true;
    document.body.classList.remove('no-scroll');
    if (headerTitleEl) headerTitleEl.textContent = 'Détails du jeu';
    left.innerHTML = '';
    right.innerHTML = '';
  }

  overlay.addEventListener('click', closeModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.hidden) closeModal();
  });

  async function fetchGameDetails(gameId) {
    const url = `${BASE}bdd/get_game_details.php?id=${encodeURIComponent(gameId)}`;
    const res = await fetch(url, {
      headers: { 'Accept': 'application/json' }
    });
    if (!res.ok) throw new Error('Erreur lors du chargement des détails du jeu');
    return res.json();
  }

  // Sanitize HTML de description (autorise balises de mise en forme simples)
  function sanitizeCommentHtml(inputHtml) {
    const temp = document.createElement('div');
    temp.innerHTML = inputHtml;
    const allowed = new Set(['b','strong','i','em','u','br','p','div','span']);

    function traverse(node) {
      const children = Array.from(node.childNodes);
      for (const child of children) {
        if (child.nodeType === Node.ELEMENT_NODE) {
          const tag = child.tagName.toLowerCase();
          if (allowed.has(tag)) {
            [...child.attributes].forEach(attr => child.removeAttribute(attr.name));
            traverse(child);
          } else {
            traverse(child);
            const parent = child.parentNode;
            while (child.firstChild) {
              parent.insertBefore(child.firstChild, child);
            }
            parent.removeChild(child);
          }
        }
      }
    }

    traverse(temp);

    Array.from(temp.querySelectorAll('div, p')).forEach(el => {
      const hasContent = (el.textContent && el.textContent.trim().length > 0) || el.querySelector('br');
      if (!hasContent) {
        const br = document.createElement('br');
        el.parentNode.replaceChild(br, el);
      }
    });

    return temp.innerHTML;
  }

  function sanitizeRichText(input) {
    const s = String(input || '');
    const hasTags = /<[^>]+>/.test(s);
    const html = hasTags ? s : s.replace(/\r?\n/g, '<br>');
    return sanitizeCommentHtml(html);
  }

  function renderLeft(game) {
    const container = document.createElement('div');
    container.className = 'game-modal-left-inner';
    // Placer le titre dans l'en-tête de la modale
    if (headerTitleEl) {
      const t = (game.titre || '').trim();
      headerTitleEl.textContent = t ? `Détails du jeu ${t}` : 'Détails du jeu';
    }
    const img = document.createElement('img');
    img.className = 'game-modal__image';
    img.src = game.image_url || game.image || '';
    img.alt = game.titre || 'Image du jeu';

    const metaList = document.createElement('ul');
    metaList.className = 'game-modal__meta';

    function addMeta(label, value) {
      const li = document.createElement('li');
      const strong = document.createElement('strong');
      strong.textContent = label + ': ';
      const span = document.createElement('span');
      span.textContent = (value && String(value).trim()) ? String(value) : '—';
      li.appendChild(strong);
      li.appendChild(span);
      metaList.appendChild(li);
    }

    addMeta('Catégorie', game.categorie);
    addMeta('Note', game.note_moyenne);
    addMeta('Date de sortie', game.date_sortie);
    addMeta('Plateformes', game.plateformes);
    addMeta('Développeur', game.developpeur);
    addMeta('Éditeur', game.editeur);
    addMeta('Vues', game.vue);

    const descTitle = document.createElement('h5');
    descTitle.textContent = 'Description';

    const desc = document.createElement('p');
    desc.className = 'game-modal__description';
    desc.innerHTML = sanitizeRichText(game.description || '—');

    container.appendChild(img);
    container.appendChild(metaList);
    container.appendChild(descTitle);
    container.appendChild(desc);
    left.innerHTML = '';
    left.appendChild(container);
  }

  function renderComments(data) {
    const { comments, current_user_id, is_admin } = data;
    const canPost = !!current_user_id;

    const wrapper = document.createElement('div');
    wrapper.className = 'game-modal-comments';

    const head = document.createElement('div');
    head.className = 'game-modal-comments__header';
    const h = document.createElement('h5');
    h.textContent = `Nombre de commentaires : ${comments.length}`;
    head.appendChild(h);
    wrapper.appendChild(head);

    const list = document.createElement('div');
    list.className = 'game-modal-comments__list';
    // Helper pour tenir le compteur à jour en ignorant les feedbacks locaux
    function updateCount() {
      const count = list.querySelectorAll('.game-modal-comment:not([data-local-only="true"])').length;
      h.textContent = `Nombre de commentaires : ${count}`;
    }

    comments.forEach((c) => {
      const item = document.createElement('div');
      item.className = 'game-modal-comment';
      item.dataset.commentId = c.id;

      const top = document.createElement('div');
      top.className = 'game-modal-comment__top';
      const author = document.createElement('span');
      author.className = 'game-modal-comment__author';
      const displayPseudo = c.pseudo || `Utilisateur #${c.user_id}`;
      const displayRole = c.role ? ` · ${c.role}` : '';
      author.textContent = `${displayPseudo}${displayRole}`;
      const date = document.createElement('span');
      date.className = 'game-modal-comment__date';
      date.textContent = c.created_at || '';
      top.appendChild(author);
      top.appendChild(date);

      const content = document.createElement('div');
      content.className = 'game-modal-comment__content';
      content.innerHTML = c.contenu || '';

      const actions = document.createElement('div');
      actions.className = 'game-modal-comment__actions';
      const canDelete = is_admin || (current_user_id && Number(current_user_id) === Number(c.user_id));
      if (canDelete) {
        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'game-modal-comment__delete';
        delBtn.setAttribute('title', 'Supprimer ce commentaire');
        delBtn.setAttribute('aria-label', 'Supprimer ce commentaire');
        delBtn.innerHTML = `
          <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
            <path d="M9 3h6a1 1 0 0 1 1 1v2h4a1 1 0 1 1 0 2h-1.05l-1.07 12.01A2 2 0 0 1 15.89 22H8.11a2 2 0 0 1-1.99-1.99L5.05 8H4a1 1 0 1 1 0-2h4V4a1 1 0 0 1 1-1Zm1 3h4V5h-4v1ZM7.07 8l1.02 11.47c.03.28.26.49.53.49h7.76c.27 0 .5-.21.53-.49L18.93 8H7.07ZM10 10a1 1 0 0 1 1 1v7a1 1 0 1 1-2 0v-7a1 1 0 0 1 1-1Zm4 0a1 1 0 0 1 1 1v7a1 1 0 1 1-2 0v-7a1 1 0 0 1 1-1Z"/>
          </svg>`;
        delBtn.addEventListener('click', async () => {
          try {
            const fd = new FormData();
            fd.append('action', 'delete');
            fd.append('comment_id', String(c.id));
            const res = await fetch(`${BASE}bdd/comment_actions.php`, { method: 'POST', body: fd });
            const j = await res.json();
            if (!res.ok || !j.success) throw new Error(j.error || 'Suppression échouée');
            item.remove();
            updateCount();
          } catch (err) {
            alert(err.message || 'Erreur lors de la suppression');
          }
        });
        actions.appendChild(delBtn);
      }

      item.appendChild(top);
      item.appendChild(content);
      item.appendChild(actions);
      list.appendChild(item);
    });

    wrapper.appendChild(list);

    const formWrap = document.createElement('div');
    formWrap.className = 'game-modal-comments__form';
    if (canPost) {
      const form = document.createElement('form');
      const toolbar = document.createElement('div');
      toolbar.className = 'game-modal-comments__toolbar';
      toolbar.innerHTML = `
        <button type="button" data-cmd="bold" title="Gras"><strong>G</strong></button>
        <button type="button" data-cmd="italic" title="Italique"><em>I</em></button>
        <button type="button" data-cmd="underline" title="Souligné"><u>S</u></button>
        <span class="game-modal-comments__emoji">
          <button type="button" data-emoji="😊" title="Smiley">😊</button>
          <button type="button" data-emoji="👍" title="Pouce">👍</button>
          <button type="button" data-emoji="🎮" title="Jeu">🎮</button>
        </span>
        <span class="game-modal-comments__counter">0/${MAX_COMMENT_CHARS}</span>
      `;
      const editor = document.createElement('div');
      editor.className = 'game-modal-comments__editor';
      editor.id = 'commentEditor';
      editor.setAttribute('contenteditable', 'true');
      editor.setAttribute('role', 'textbox');
      editor.setAttribute('aria-multiline', 'true');
      const actionsBar = document.createElement('div');
      actionsBar.className = 'game-modal-comments__form-actions';
      const submitBtn = document.createElement('button');
      submitBtn.type = 'submit';
      submitBtn.className = 'btn btn-primary';
      submitBtn.textContent = 'Envoyer';
      actionsBar.appendChild(submitBtn);
      form.appendChild(toolbar);
      form.appendChild(editor);
      form.appendChild(actionsBar);

      toolbar.addEventListener('click', (ev) => {
        const btn = ev.target.closest('button');
        if (!btn) return;
        const cmd = btn.getAttribute('data-cmd');
        const emoji = btn.getAttribute('data-emoji');
        editor.focus();
        if (cmd) {
          document.execCommand(cmd, false);
        } else if (emoji) {
          const sel = window.getSelection();
          if (sel && sel.rangeCount > 0) {
            const range = sel.getRangeAt(0);
            range.deleteContents();
            range.insertNode(document.createTextNode(emoji));
            range.collapse(false);
            sel.removeAllRanges();
            sel.addRange(range);
          } else {
            editor.textContent += emoji;
          }
        }
      });

      const counterEl = toolbar.querySelector('.game-modal-comments__counter');
      function updateCounter() {
        const text = stripTags(editor.innerHTML);
        counterEl.textContent = `${text.length}/${MAX_COMMENT_CHARS}`;
        counterEl.classList.toggle('over', text.length > MAX_COMMENT_CHARS);
      }
      editor.addEventListener('input', updateCounter);
      updateCounter();

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const rawHtml = editor.innerHTML;
        const textOnly = stripTags(rawHtml);
        if (!textOnly) return;
        if (textOnly.length > MAX_COMMENT_CHARS) {
          alert(`Votre commentaire dépasse ${MAX_COMMENT_CHARS} caractères.`);
          return;
        }
        if (containsProfanity(textOnly)) {
          const feedbackItem = document.createElement('div');
          feedbackItem.className = 'game-modal-comment game-modal-comment--feedback';
          feedbackItem.setAttribute('data-local-only', 'true');
          const topFb = document.createElement('div');
          topFb.className = 'game-modal-comment__top';
          const authorFb = document.createElement('span');
          authorFb.className = 'game-modal-comment__author';
          authorFb.textContent = 'Modération · système';
          const dateFb = document.createElement('span');
          dateFb.className = 'game-modal-comment__date';
          dateFb.textContent = new Date().toLocaleString();
          topFb.appendChild(authorFb);
          topFb.appendChild(dateFb);
          const contentFb = document.createElement('div');
          contentFb.className = 'game-modal-comment__content';
          contentFb.innerHTML = 'Votre message contient des mots vulgaires et n\'a pas été publié. Seul vous voyez cet avertissement.';
          feedbackItem.appendChild(topFb);
          feedbackItem.appendChild(contentFb);
          list.appendChild(feedbackItem);
          list.scrollTop = list.scrollHeight;
          editor.innerHTML = '';
          updateCounter();
          return;
        }
        const contenu = sanitizeHtml(rawHtml);
        try {
          const fd = new FormData();
          fd.append('action', 'create');
          fd.append('contenu', contenu);
          fd.append('jeu_id', String(data.game.id));
          const res = await fetch(`${BASE}bdd/comment_actions.php`, { method: 'POST', body: fd });
          const j = await res.json();
          if (!res.ok || !j.success) throw new Error(j.error || 'Publication échouée');
          const item = document.createElement('div');
          item.className = 'game-modal-comment';
          if (j.comment_id) item.dataset.commentId = String(j.comment_id);
          const top = document.createElement('div');
          top.className = 'game-modal-comment__top';
          const author = document.createElement('span');
          author.className = 'game-modal-comment__author';
          const displayPseudo = j.current_user_pseudo || 'Vous';
          const displayRole = j.current_user_role ? ` · ${j.current_user_role}` : '';
          author.textContent = `${displayPseudo}${displayRole}`;
          const date = document.createElement('span');
          date.className = 'game-modal-comment__date';
          date.textContent = j.created_at || '';
          top.appendChild(author);
          top.appendChild(date);
          const content = document.createElement('div');
          content.className = 'game-modal-comment__content';
          content.innerHTML = contenu;
          const actions = document.createElement('div');
          actions.className = 'game-modal-comment__actions';
          // Afficher la poubelle pour le commentaire nouvellement publié (propriétaire toujours autorisé)
          if (j.comment_id) {
            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'game-modal-comment__delete';
            delBtn.setAttribute('title', 'Supprimer ce commentaire');
            delBtn.setAttribute('aria-label', 'Supprimer ce commentaire');
            delBtn.innerHTML = `
              <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                <path d="M9 3h6a1 1 0 0 1 1 1v2h4a1 1 0 1 1 0 2h-1.05l-1.07 12.01A2 2 0 0 1 15.89 22H8.11a2 2 0 0 1-1.99-1.99L5.05 8H4a1 1 0 1 1 0-2h4V4a1 1 0 0 1 1-1Zm1 3h4V5h-4v1ZM7.07 8l1.02 11.47c.03.28.26.49.53.49h7.76c.27 0 .5-.21.53-.49L18.93 8H7.07ZM10 10a1 1 0 0 1 1 1v7a1 1 0 1 1-2 0v-7a1 1 0 0 1 1-1Zm4 0a1 1 0 0 1 1 1v7a1 1 0 1 1-2 0v-7a1 1 0 0 1 1-1Z"/>
              </svg>`;
            delBtn.addEventListener('click', async () => {
              try {
                const fd = new FormData();
                fd.append('action', 'delete');
                fd.append('comment_id', String(j.comment_id));
                const res = await fetch(`${BASE}bdd/comment_actions.php`, { method: 'POST', body: fd });
                const r = await res.json();
                if (!res.ok || !r.success) throw new Error(r.error || 'Suppression échouée');
                item.remove();
                updateCount();
              } catch (err) {
                alert(err.message || 'Erreur lors de la suppression');
              }
            });
            actions.appendChild(delBtn);
          }
          item.appendChild(top);
          item.appendChild(content);
          item.appendChild(actions);
          list.appendChild(item);
          list.scrollTop = list.scrollHeight;
          editor.innerHTML = '';
          updateCounter();
          updateCount();
        } catch (err) {
          alert(err.message || 'Erreur lors de la publication');
        }
      });
      formWrap.appendChild(form);
    } else {
      const info = document.createElement('p');
      info.className = 'game-modal-comments__signin';
      info.textContent = 'Connectez-vous pour poster un commentaire.';
      formWrap.appendChild(info);
    }

    right.innerHTML = '';
    right.appendChild(wrapper);
    // Positionner la scrollbar en bas pour voir le plus récent
    setTimeout(() => { list.scrollTop = list.scrollHeight; }, 0);
    right.appendChild(formWrap);
    // Initialiser le compteur à partir de la liste rendue
    updateCount();
  }

  async function openGame(gameId) {
    try {
      const data = await fetchGameDetails(gameId);
      // data: { game: {...}, comments: [...], current_user_id, is_admin }
      openModal();
      renderLeft(data.game);
      renderComments(data);
    } catch (err) {
      alert(err.message || 'Impossible de charger le jeu');
    }
  }

  // Délégation de clic sur les cartes contenant data-game-id
  document.addEventListener('click', (e) => {
    const card = e.target.closest('[data-game-id]');
    if (!card) return;
    const id = Number(card.getAttribute('data-game-id'));
    if (!id) return; // ignore placeholders
    e.preventDefault();
    openGame(id);
  });
})();
