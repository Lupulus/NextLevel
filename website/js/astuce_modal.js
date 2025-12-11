// Modale Astuces - inspirée de game_modal.js
(function () {
  const OVERLAY_ID = 'siteAstuceModalOverlay';
  const MODAL_ID = 'siteAstuceModal';
  const LEFT_ID = 'astuceModalLeft';
  const RIGHT_ID = 'astuceModalRight';
  const CLOSE_ID = 'astuceModalCloseBtn';
  const BASE = (typeof window !== 'undefined' && window.NL_BASE_PATH) ? window.NL_BASE_PATH : '';

  const overlay = document.getElementById(OVERLAY_ID);
  const modal = document.getElementById(MODAL_ID);
  const left = document.getElementById(LEFT_ID);
  const right = document.getElementById(RIGHT_ID);
  const closeBtn = document.getElementById(CLOSE_ID);

  function openModal() {
    if (!overlay || !modal) return;
    overlay.hidden = false;
    modal.hidden = false;
    document.body.classList.add('no-scroll');
  }

  function closeModal() {
    if (!overlay || !modal) return;
    overlay.hidden = true;
    modal.hidden = true;
    document.body.classList.remove('no-scroll');
    left.innerHTML = '';
    right.innerHTML = '';
  }

  if (overlay) overlay.addEventListener('click', closeModal);
  if (closeBtn) closeBtn.addEventListener('click', closeModal);

  // Helpers similaires à ceux de game_modal.js
  const escapeRegExp = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  const normalizeText = (s) => s
    .toLowerCase()
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/\s+/g, ' ')
    .trim();

  let PROFANITY_PATTERNS = [];

  function normalizeImg(raw) {
    if (!raw) return `${BASE}assets/default-astuces.jpg`;
    const s = String(raw);
    if (/^https?:\/\//i.test(s)) return s;
    if (s.startsWith('/')) {
      // retirer le slash de tête si BASE pointe vers la racine du site
      return `${BASE}${s.replace(/^\//, '')}`;
    }
    // chemin relatif (ex: assets/…)
    return `${BASE}${s}`;
  }
  function compileProfanityPatterns(words) {
    PROFANITY_PATTERNS = words.map((w) => {
      const base = escapeRegExp(normalizeText(w));
      const flexible = base.split('').map((c) => escapeRegExp(c)).join('[\*\._-]*');
      return new RegExp(`(^|[^a-z0-9])${flexible}([^a-z0-9]|$)`, 'i');
    });
  }

  async function loadProfanityList() {
    try {
      const res = await fetch(`${BASE}config/profanity.json`, { cache: 'no-store' });
      if (!res.ok) throw new Error('failed');
      const json = await res.json();
      const words = Array.isArray(json) ? json : (Array.isArray(json.words) ? json.words : []);
      compileProfanityPatterns(words);
    } catch (e) {
      compileProfanityPatterns(['con','connard','pute','merde','fdp','salope','batard','encule','abruti','idiot','imbecile']);
    }
  }
  loadProfanityList();

  function containsProfanity(text) {
    const t = normalizeText(text);
    return PROFANITY_PATTERNS.some((rx) => rx.test(t));
  }

  // Sanitize texte brut (échappe tout)
  function sanitizeHtml(s) {
    const div = document.createElement('div');
    div.textContent = s;
    return div.innerHTML;
  }

  // Sanitize HTML de commentaire (autorise balises de mise en forme simples)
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
            // Supprimer tous les attributs
            [...child.attributes].forEach(attr => child.removeAttribute(attr.name));
            traverse(child);
          } else {
            // Déballer l'élément non autorisé et conserver son contenu
            traverse(child);
            const parent = child.parentNode;
            while (child.firstChild) {
              parent.insertBefore(child.firstChild, child);
            }
            parent.removeChild(child);
          }
        }
        // garder les noeuds texte tels quels
      }
    }

    traverse(temp);

    // Remplacer conteneurs vides par <br> pour préserver les retours
    Array.from(temp.querySelectorAll('div, p')).forEach(el => {
      const hasContent = (el.textContent && el.textContent.trim().length > 0) || el.querySelector('br');
      if (!hasContent) {
        const br = document.createElement('br');
        el.parentNode.replaceChild(br, el);
      }
    });

    return temp.innerHTML;
  }

  // Sanitize contenu riche pour description (préserve retours et balises simples)
  function sanitizeRichText(input) {
    const s = String(input || '');
    const hasTags = /<[^>]+>/.test(s);
    const html = hasTags ? s : s.replace(/\r?\n/g, '<br>');
    return sanitizeCommentHtml(html);
  }

  const MAX_COMMENT_CHARS = 300;
  function stripTags(html) {
    const div = document.createElement('div');
    div.innerHTML = html;
    return (div.textContent || div.innerText || '').trim();
  }

  async function fetchAstuceDetails(id) {
    const res = await fetch(`${BASE}bdd/get_astuce_details.php?id=${encodeURIComponent(id)}`, { cache: 'no-store' });
    if (!res.ok) throw new Error('Network');
    return res.json();
  }

  function formatDate(dateStr) {
    if (!dateStr) return '';
    try {
      const d = new Date(dateStr);
      return d.toLocaleDateString('fr-FR', { day: '2-digit', month: 'long', year: 'numeric' });
    } catch (_) {
      return String(dateStr);
    }
  }

  function renderDetails(astuce, comments, user) {
    const titre = sanitizeHtml(astuce.titre || 'Astuce');
    const cat = sanitizeHtml(astuce.categorie || 'Divers');
    const img = sanitizeHtml(normalizeImg(astuce.image_url));
    const descHtml = sanitizeRichText(astuce.description || '');
    const vues = Number(astuce.vue || astuce.vues || 0);
    const created = formatDate(astuce.created_at || astuce.date_creation || '');

    // Colonne gauche: image + métadonnées + description (aligné modale Jeux)
    left.innerHTML = `
      <div class="game-modal-left-inner">
        <img src="${img}" alt="Image astuce" class="game-modal__image" />
        <ul class="game-modal__meta">
          <li><strong>Vues:</strong> ${vues}</li>
          <li><strong>Catégorie:</strong> ${cat}</li>
          ${created ? `<li><strong>Créée:</strong> ${created}</li>` : ''}
        </ul>
        ${descHtml ? `<h5>Description</h5><div class="game-modal__description">${descHtml}</div>` : ''}
      </div>
    `;

    // Colonne droite: système de commentaires (aligné modale Jeux)
    const canComment = !!(user && user.logged_in);
    // Ordonner les commentaires du plus ancien au plus récent pour que le dernier soit en bas
    const sortedComments = (comments || []).slice().sort((a, b) => {
      const da = new Date(a.created_at || a.date_creation || 0).getTime();
      const db = new Date(b.created_at || b.date_creation || 0).getTime();
      return da - db;
    });
    const commentItems = sortedComments.map((c) => {
      const own = user && user.logged_in && (String(user.user_id) === String(c.user_id));
      const created = formatDate(c.created_at || c.date_creation || '');
      return `
        <div class="game-modal-comment" data-comment-id="${c.id}">
          <div class="game-modal-comment__top">
            <span class="game-modal-comment__author">${sanitizeHtml(c.pseudo)}</span>
            <span class="game-modal-comment__date">${sanitizeHtml(created || c.created_at || '')}</span>
          </div>
          <div class="game-modal-comment__content">${sanitizeCommentHtml(c.contenu)}</div>
          ${own ? `<button class="game-modal-comment__delete" title="Supprimer" aria-label="Supprimer" data-del-id="${c.id}">
              <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                <path d="M9 3h6a1 1 0 0 1 1 1v2h4a1 1 0 1 1 0 2h-1l-1 12a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 8H4a1 1 0 1 1 0-2h4V4a1 1 0 0 1 1-1Zm1 3v1h4V6h-4Zm-1 5a1 1 0 0 1 1 1v7a1 1 0 1 1-2 0v-7a1 1 0 0 1 1-1Zm5 0a1 1 0 0 1 1 1v7a1 1 0 1 1-2 0v-7a1 1 0 0 1 1-1Z"></path>
              </svg>
            </button>` : ''}
        </div>`;
    }).join('');

    right.innerHTML = `
      <div class="game-modal-comments__header">
        <h5>Nombre de commentaires : ${comments.length}</h5>
      </div>
      <div id="astuceCommentsList" class="game-modal-comments__list">${commentItems || '<p>Aucun commentaire.</p>'}</div>
      ${canComment ? `
        <form id="astuceCommentForm" class="game-modal-comments__form">
          <div class="game-modal-comments__toolbar">
            <button type="button" data-cmd="bold" title="Gras"><strong>G</strong></button>
            <button type="button" data-cmd="italic" title="Italique"><em>I</em></button>
            <button type="button" data-cmd="underline" title="Souligné"><u>S</u></button>
            <span class="game-modal-comments__emoji">
              <button type="button" data-emoji="😊" title="Smiley">😊</button>
              <button type="button" data-emoji="👍" title="Pouce">👍</button>
              <button type="button" data-emoji="🎮" title="Jeu">🎮</button>
            </span>
            <span class="game-modal-comments__counter">0/${MAX_COMMENT_CHARS}</span>
          </div>
          <div id="astuceCommentEditor" class="game-modal-comments__editor" contenteditable="true" role="textbox" aria-multiline="true"></div>
          <div class="game-modal-comments__form-actions">
            <span id="astuceCommentWarning" class="comment-form__warning" style="display:none;color:#ff6f6f;">Contenu inapproprié détecté.</span>
            <button type="submit" class="btn btn-primary">Envoyer</button>
          </div>
        </form>
      ` : `<p class="comment-login-info">Connectez-vous pour commenter.</p>`}
    `;

    // Titre dans l’en-tête de la modale
    const titleEl = document.getElementById('astuceModalTitle');
    if (titleEl) titleEl.textContent = `Détail de l\'astuce ${titre}`;
  }

  async function openAstuce(id) {
    try {
      openModal();
      left.innerHTML = '<div class="game-modal__loading">Chargement...</div>';
      right.innerHTML = '<div class="game-modal__loading">Chargement...</div>';
      const data = await fetchAstuceDetails(id);
      renderDetails(data.astuce, data.comments || [], data.user || {});
      wireCommentActions(id);
    } catch (e) {
      right.innerHTML = '<p style="color:#ff6f6f">Erreur de chargement des détails.</p>';
    }
  }

  function wireCommentActions(astuceId) {
    const form = document.getElementById('astuceCommentForm');
    const editor = document.getElementById('astuceCommentEditor');
    const toolbar = document.querySelector('.game-modal-comments__toolbar');
    const counterEl = toolbar ? toolbar.querySelector('.game-modal-comments__counter') : null;
    const warning = document.getElementById('astuceCommentWarning');
    const list = document.getElementById('astuceCommentsList');
    const header = document.querySelector('.game-modal-comments__header h5');

    function updateCount() {
      const count = list ? list.querySelectorAll('.game-modal-comment:not([data-local-only])').length : 0;
      if (header) header.textContent = `Nombre de commentaires : ${count}`;
    }

    function updateCounter() {
      if (!counterEl || !editor) return;
      const text = stripTags(editor.innerHTML);
      counterEl.textContent = `${text.length}/${MAX_COMMENT_CHARS}`;
      counterEl.classList.toggle('over', text.length > MAX_COMMENT_CHARS);
    }
    updateCounter();
    // Mettre à jour le compteur et le nombre au chargement initial
    updateCount();
    // Forcer la scrollbar des commentaires en bas à l’ouverture
    if (list) {
      list.scrollTop = list.scrollHeight;
    }

    if (toolbar && editor) {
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
        updateCounter();
      });
      editor.addEventListener('input', updateCounter);
    }

    if (form && editor) {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const textOnly = stripTags(editor.innerHTML);
        if (!textOnly) return;
        if (textOnly.length > MAX_COMMENT_CHARS) {
          alert(`Votre commentaire dépasse ${MAX_COMMENT_CHARS} caractères.`);
          return;
        }
        if (containsProfanity(textOnly)) {
          // Dupliquer le feedback de la modale jeux: insérer un commentaire de modération
          const fb = document.createElement('div');
          fb.className = 'game-modal-comment game-modal-comment--feedback';
          fb.setAttribute('data-local-only', '1');
          fb.innerHTML = `
            <div class=\"game-modal-comment__top\">
              <span class=\"game-modal-comment__author\">Modération</span>
              <span class=\"game-modal-comment__date\">${new Date().toLocaleString('fr-FR')}</span>
            </div>
            <div class=\"game-modal-comment__content\">Veuillez reformuler : langage inapproprié détecté.</div>
          `;
          list.appendChild(fb);
          list.scrollTop = list.scrollHeight;
          updateCount();
          return;
        }
        if (warning) warning.style.display = 'none';
        try {
          const res = await fetch(`${BASE}bdd/astuce_comment_actions.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ action: 'create', astuce_id: String(astuceId), contenu: sanitizeCommentHtml(editor.innerHTML) })
          });
          const json = await res.json();
          if (json && json.success && json.comment) {
            const c = json.comment;
            const ownHtml = `
              <div class="game-modal-comment" data-comment-id="${c.id}">
                <div class="game-modal-comment__top">
                  <span class="game-modal-comment__author">${sanitizeHtml(c.pseudo)}</span>
                  <span class="game-modal-comment__date">${sanitizeHtml(c.created_at)}</span>
                </div>
                <div class="game-modal-comment__content">${sanitizeCommentHtml(c.contenu)}</div>
                <button class="game-modal-comment__delete" title="Supprimer" aria-label="Supprimer" data-del-id="${c.id}">
                  <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                    <path d="M9 3h6a1 1 0 0 1 1 1v2h4a1 1 0 1 1 0 2h-1l-1 12a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 8H4a1 1 0 1 1 0-2h4V4a1 1 0 0 1 1-1Zm1 3v1h4V6h-4Zm-1 5a1 1 0 0 1 1 1v7a1 1 0 1 1-2 0v-7a1 1 0 0 1 1-1Zm5 0a1 1 0 0 1 1 1v7a1 1 0 1 1-2 0v-7a1 1 0 0 1 1-1Z"></path>
                  </svg>
                </button>
              </div>`;
            // Ajouter en bas pour que le dernier message soit en bas
            list.insertAdjacentHTML('beforeend', ownHtml);
            list.scrollTop = list.scrollHeight;
            editor.innerHTML = '';
            updateCounter();
            updateCount();
          }
        } catch (err) {
          console.error('create comment error', err);
        }
      });
    }

    list?.addEventListener('click', async (e) => {
      const btn = e.target.closest('[data-del-id]');
      if (!btn) return;
      const cid = btn.getAttribute('data-del-id');
      try {
        const res = await fetch(`${BASE}bdd/astuce_comment_actions.php`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ action: 'delete', comment_id: String(cid) })
        });
        const json = await res.json();
        if (json && json.success) {
          const wrap = list.querySelector(`[data-comment-id="${cid}"]`);
          wrap?.remove();
          updateCount();
        }
      } catch (err) {
        console.error('delete comment error', err);
      }
    });
  }

  // Ouvrir modale au clic d'une carte astuce
  document.addEventListener('click', (e) => {
    const card = e.target.closest('[data-astuce-id]');
    if (!card) return;
    const id = card.getAttribute('data-astuce-id');
    if (!id) return;
    openAstuce(id);
  });
})();
