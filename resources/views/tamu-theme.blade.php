<style>
    .tamu-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        padding: 1.5rem 1.75rem;
        margin-bottom: 1.25rem;
        color: #ffffff;
        background: linear-gradient(135deg, #0b4a8f 0%, #0f6f8f 48%, #0d9488 100%);
        box-shadow: 0 18px 40px -24px rgba(13, 148, 136, 0.75);
    }

    .tamu-hero::before,
    .tamu-hero::after {
        content: "";
        position: absolute;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.12);
        pointer-events: none;
    }

    .tamu-hero::before {
        width: 220px;
        height: 220px;
        top: -120px;
        right: -60px;
    }

    .tamu-hero::after {
        width: 140px;
        height: 140px;
        bottom: -80px;
        right: 120px;
        background: rgba(125, 211, 252, 0.16);
    }

    .tamu-hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .tamu-hero-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 3.25rem;
        height: 3.25rem;
        flex-shrink: 0;
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.28);
    }

    .tamu-hero-kicker {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #cffafe;
    }

    .tamu-hero h1 {
        margin: 0.2rem 0 0.35rem;
        font-size: clamp(1.35rem, 2.4vw, 1.85rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: 0.01em;
    }

    .tamu-hero p {
        margin: 0;
        max-width: 46rem;
        font-size: 0.875rem;
        line-height: 1.55;
        color: rgba(240, 249, 255, 0.88);
    }

    .tamu-hero-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.9rem;
    }

    .tamu-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.65rem;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #f0fdfa;
    }

    .tamu-card > .fi-section {
        border-radius: 1.1rem;
        border: 1px solid #dbeafe;
        background: #ffffff;
        box-shadow: 0 12px 32px -24px rgba(13, 148, 136, 0.55);
    }

    .tamu-card > .fi-section .fi-section-header {
        border-bottom: 1px solid #eff6ff;
        padding-bottom: 0.75rem;
    }

    .tamu-card > .fi-section .fi-section-header-heading {
        color: #0b4a8f;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .tamu-card > .fi-section .fi-section-header-icon {
        color: #0d9488;
    }

    .tamu-card > .fi-section .fi-section-header-description {
        color: #64748b;
    }

    .tamu-jenis-grid {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.85rem;
        width: 100%;
    }

    .tamu-jenis-grid .fi-fo-radio-label {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        width: 100%;
        margin: 0;
        padding: 1rem 1.05rem;
        border: 1.5px solid #dbeafe;
        border-radius: 1rem;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
        cursor: pointer;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease, background 0.18s ease;
    }

    .tamu-jenis-grid .fi-fo-radio-label:hover {
        border-color: #7dd3fc;
        transform: translateY(-1px);
    }

    .tamu-jenis-grid .fi-fo-radio-label:has(input:checked) {
        border-color: #0d9488;
        background: linear-gradient(135deg, #eff6ff 0%, #ecfeff 100%);
        box-shadow: 0 12px 26px -18px rgba(13, 148, 136, 0.75);
    }

    .tamu-jenis-grid .fi-radio-input {
        margin-top: 0.2rem;
        accent-color: #0d9488;
    }

    .tamu-jenis-grid .fi-fo-radio-label-text p {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .tamu-jenis-grid .fi-fo-radio-label-description {
        font-size: 0.78rem !important;
        font-weight: 400 !important;
        color: #64748b !important;
        line-height: 1.4;
        margin-top: 0.15rem !important;
    }

    .tamu-webcam-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
        gap: 1.1rem;
        align-items: stretch;
    }

    .tamu-webcam-stage {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 250px;
        overflow: hidden;
        border-radius: 1.1rem;
        border: 1px solid #bfdbfe;
        background: radial-gradient(circle at 20% 20%, #123b6d 0%, #0f172a 70%);
        aspect-ratio: 4 / 3;
    }

    .tamu-webcam-stage video,
    .tamu-webcam-stage img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .tamu-webcam-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        padding: 1.5rem;
        text-align: center;
        color: #cbd5e1;
        font-size: 0.82rem;
    }

    .tamu-webcam-placeholder svg {
        width: 2.5rem;
        height: 2.5rem;
        color: #5eead4;
        opacity: 0.9;
    }

    .tamu-webcam-live {
        position: absolute;
        top: 0.75rem;
        left: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.28rem 0.6rem;
        border-radius: 9999px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #ecfdf5;
        background: rgba(5, 150, 105, 0.82);
        backdrop-filter: blur(4px);
    }

    .tamu-webcam-live::before {
        content: "";
        width: 0.45rem;
        height: 0.45rem;
        border-radius: 9999px;
        background: #6ee7b7;
        box-shadow: 0 0 0 3px rgba(110, 231, 183, 0.25);
    }

    .tamu-webcam-side {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding: 1rem;
        border-radius: 1.1rem;
        border: 1px solid #dbeafe;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
    }

    .tamu-webcam-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #0b4a8f;
    }

    .tamu-webcam-hint {
        font-size: 0.75rem;
        line-height: 1.5;
        color: #64748b;
    }

    .tamu-webcam-error {
        padding: 0.7rem 0.8rem;
        border-radius: 0.75rem;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 0.78rem;
        line-height: 1.45;
    }

    .tamu-webcam-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
    }

    .tamu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.58rem 0.95rem;
        border-radius: 0.75rem;
        border: 1px solid transparent;
        font-size: 0.8rem;
        font-weight: 700;
        line-height: 1.2;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }

    .tamu-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .tamu-btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .tamu-btn-primary {
        color: #ffffff;
        background: linear-gradient(135deg, #0b4a8f 0%, #0d9488 100%);
        box-shadow: 0 10px 22px -14px rgba(13, 148, 136, 0.8);
    }

    .tamu-btn-teal {
        color: #ffffff;
        background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
        box-shadow: 0 10px 22px -14px rgba(20, 184, 166, 0.8);
    }

    .tamu-btn-soft {
        color: #0b4a8f;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .tamu-btn-danger {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .tamu-list-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-bottom: 1.25rem;
    }

    .tamu-list-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
        margin-top: 1rem;
        max-width: 28rem;
    }

    .tamu-list-stat {
        padding: 0.7rem 0.85rem;
        border-radius: 0.9rem;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #f0fdfa;
    }

    .tamu-list-stat strong {
        display: block;
        font-size: 1.15rem;
        line-height: 1.2;
        color: #ffffff;
    }

    .tamu-list-stat span {
        font-size: 0.7rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: rgba(224, 242, 254, 0.85);
    }

    .tamu-preview-shell {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .tamu-filter-card {
        padding: 1.15rem 1.2rem;
        border-radius: 1.1rem;
        border: 1px solid #dbeafe;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
        box-shadow: 0 14px 34px -28px rgba(13, 148, 136, 0.6);
    }

    .tamu-filter-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 0.9rem;
    }

    .tamu-filter-kicker {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #0d9488;
    }

    .tamu-filter-title {
        margin: 0.15rem 0 0.2rem;
        font-size: 1.05rem;
        font-weight: 800;
        color: #0b4a8f;
    }

    .tamu-filter-subtitle {
        margin: 0;
        font-size: 0.78rem;
        line-height: 1.45;
        color: #64748b;
        max-width: 44rem;
    }

    .tamu-filter-count {
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        padding: 0.55rem 0.85rem;
        border-radius: 0.85rem;
        background: linear-gradient(135deg, #0b4a8f 0%, #0d9488 100%);
        color: #ffffff;
        box-shadow: 0 10px 22px -16px rgba(13, 148, 136, 0.8);
    }

    .tamu-filter-count strong {
        font-size: 1.1rem;
        line-height: 1.1;
    }

    .tamu-filter-count span {
        font-size: 0.62rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: rgba(224, 242, 254, 0.9);
    }

    .tamu-filter-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 0.25rem;
        padding: 0.3rem;
        margin-bottom: 0.9rem;
        border-radius: 0.9rem;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        max-width: 100%;
    }

    .tamu-filter-tab {
        padding: 0.5rem 0.85rem;
        border: 0;
        border-radius: 0.7rem;
        background: transparent;
        color: #0b4a8f;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
    }

    .tamu-filter-tab:hover {
        background: rgba(255, 255, 255, 0.7);
    }

    .tamu-filter-tab.is-active {
        color: #ffffff;
        background: linear-gradient(135deg, #0b4a8f 0%, #0d9488 100%);
        box-shadow: 0 8px 18px -12px rgba(13, 148, 136, 0.85);
    }

    .tamu-filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) repeat(3, minmax(150px, 1fr)) auto;
        gap: 0.7rem;
        align-items: end;
    }

    .tamu-filter-field {
        display: flex;
        flex-direction: column;
        gap: 0.28rem;
        min-width: 0;
    }

    .tamu-filter-label {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #64748b;
    }

    .tamu-filter-input,
    .tamu-filter-select {
        width: 100%;
        height: 2.45rem;
        padding: 0.5rem 0.7rem;
        border: 1px solid #bfdbfe;
        border-radius: 0.7rem;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.8rem;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .tamu-filter-input:focus,
    .tamu-filter-select:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.14);
    }

    .tamu-filter-reset {
        height: 2.45rem;
        padding: 0.5rem 0.9rem;
        border-radius: 0.7rem;
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        color: #0b4a8f;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.15s ease, transform 0.15s ease;
    }

    .tamu-filter-reset:hover {
        background: #dbeafe;
        transform: translateY(-1px);
    }

    .tamu-preview-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .tamu-preview-card {
        position: relative;
        display: grid;
        grid-template-columns: 168px minmax(0, 1fr);
        overflow: hidden;
        border-radius: 1.1rem;
        border: 1px solid #dbeafe;
        background: #ffffff;
        box-shadow: 0 16px 36px -30px rgba(13, 148, 136, 0.65);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .tamu-preview-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 4px;
        z-index: 2;
    }

    .tamu-preview-card.is-pribadi::before {
        background: linear-gradient(90deg, #1d4ed8 0%, #06b6d4 100%);
    }

    .tamu-preview-card.is-rombongan::before {
        background: linear-gradient(90deg, #0f766e 0%, #14b8a6 100%);
    }

    .tamu-preview-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 42px -28px rgba(13, 148, 136, 0.75);
    }

    .tamu-preview-photo {
        position: relative;
        min-height: 195px;
        background: linear-gradient(160deg, #eff6ff 0%, #ecfeff 100%);
        border-right: 1px solid #eff6ff;
        overflow: hidden;
    }

    .tamu-preview-photo img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .tamu-preview-photo-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: 100%;
        height: 100%;
        min-height: 195px;
        padding: 1rem;
        text-align: center;
    }

    .tamu-preview-photo-placeholder span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 3.3rem;
        height: 3.3rem;
        border-radius: 9999px;
        background: linear-gradient(135deg, #0b4a8f 0%, #0d9488 100%);
        color: #ffffff;
        font-size: 1.05rem;
        font-weight: 800;
        box-shadow: 0 10px 20px -14px rgba(13, 148, 136, 0.8);
    }

    .tamu-preview-photo-placeholder small {
        font-size: 0.68rem;
        color: #64748b;
    }

    .tamu-preview-body {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        min-width: 0;
        padding: 1rem 1.05rem 0.95rem;
    }

    .tamu-preview-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.45rem;
    }

    .tamu-preview-type {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.55rem;
        border-radius: 9999px;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .tamu-preview-type.is-pribadi {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .tamu-preview-type.is-rombongan {
        background: #ccfbf1;
        color: #0f766e;
    }

    .tamu-preview-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.3rem;
    }

    .tamu-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.5rem;
        border-radius: 9999px;
        font-size: 0.64rem;
        font-weight: 700;
        line-height: 1.3;
    }

    .tamu-badge.is-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .tamu-badge.is-info {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .tamu-badge.is-indigo {
        background: #e0e7ff;
        color: #4338ca;
    }

    .tamu-badge.is-gray {
        background: #f1f5f9;
        color: #475569;
    }

    .tamu-badge.is-success {
        background: #dcfce7;
        color: #15803d;
    }

    .tamu-badge.is-inap {
        background: #ccfbf1;
        color: #0f766e;
    }

    .tamu-preview-name {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
        line-height: 1.25;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .tamu-preview-sub {
        margin-top: -0.2rem;
        font-size: 0.74rem;
        color: #64748b;
    }

    .tamu-preview-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem 0.75rem;
        margin-top: 0.15rem;
    }

    .tamu-preview-summary-item {
        min-width: 0;
    }

    .tamu-preview-summary-item span {
        display: block;
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #94a3b8;
    }

    .tamu-preview-summary-item strong {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1.35;
        color: #1e293b;
        overflow-wrap: anywhere;
    }

    .tamu-preview-details {
        display: grid;
        gap: 0.3rem;
        margin-top: 0.1rem;
        padding-top: 0.5rem;
        border-top: 1px dashed #dbeafe;
    }

    .tamu-preview-detail {
        display: flex;
        gap: 0.5rem;
        align-items: baseline;
        font-size: 0.75rem;
        line-height: 1.4;
    }

    .tamu-preview-detail span {
        flex-shrink: 0;
        width: 96px;
        color: #64748b;
    }

    .tamu-preview-detail strong {
        min-width: 0;
        font-weight: 500;
        color: #334155;
        overflow-wrap: anywhere;
    }

    .tamu-preview-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: auto;
        padding-top: 0.65rem;
        border-top: 1px solid #eff6ff;
    }

    .tamu-preview-qr-wrap {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        min-width: 0;
    }

    .tamu-preview-qr {
        position: relative;
        flex-shrink: 0;
        width: 54px;
        height: 54px;
        padding: 3px;
        border: 1px solid #dbeafe;
        border-radius: 0.6rem;
        background: #ffffff;
    }

    .tamu-preview-qr svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    .tamu-preview-qr-extra {
        position: absolute;
        top: -0.4rem;
        right: -0.4rem;
        padding: 0.05rem 0.35rem;
        border-radius: 9999px;
        background: #0d9488;
        color: #ffffff;
        font-size: 0.58rem;
        font-weight: 800;
    }

    .tamu-preview-qr-text {
        min-width: 0;
    }

    .tamu-preview-qr-text span {
        display: block;
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #94a3b8;
    }

    .tamu-preview-qr-text strong {
        display: block;
        max-width: 145px;
        font-size: 0.68rem;
        font-weight: 600;
        color: #334155;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .tamu-preview-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
    }

    .tamu-preview-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.42rem 0.65rem;
        border-radius: 0.6rem;
        border: 1px solid transparent;
        font-size: 0.7rem;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        cursor: pointer;
        transition: transform 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }

    .tamu-preview-btn:hover {
        transform: translateY(-1px);
        text-decoration: none;
    }

    .tamu-preview-btn.is-primary {
        color: #ffffff;
        background: linear-gradient(135deg, #0b4a8f 0%, #0d9488 100%);
        box-shadow: 0 8px 16px -12px rgba(13, 148, 136, 0.85);
    }

    .tamu-preview-btn.is-soft {
        color: #0b4a8f;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .tamu-preview-btn.is-ghost {
        color: #475569;
        background: #ffffff;
        border-color: #e2e8f0;
    }

    .tamu-preview-btn.is-danger {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .tamu-preview-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        padding: 2.2rem 1.2rem;
        text-align: center;
        border-radius: 1.1rem;
        border: 1px dashed #bfdbfe;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
    }

    .tamu-preview-empty-icon {
        width: 3rem;
        height: 3rem;
        color: #0d9488;
    }

    .tamu-preview-empty-icon svg {
        width: 100%;
        height: 100%;
    }

    .tamu-preview-empty h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 800;
        color: #0b4a8f;
    }

    .tamu-preview-empty p {
        margin: 0;
        max-width: 26rem;
        font-size: 0.8rem;
        line-height: 1.5;
        color: #64748b;
    }

    @media (max-width: 1150px) {
        .tamu-preview-grid {
            grid-template-columns: 1fr;
        }

        .tamu-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .tamu-filter-field.is-search {
            grid-column: span 2;
        }
    }

    @media (max-width: 767px) {
        .tamu-hero {
            padding: 1.15rem 1.15rem;
        }

        .tamu-hero-inner {
            flex-direction: column;
        }

        .tamu-jenis-grid {
            grid-template-columns: 1fr;
        }

        .tamu-webcam-grid {
            grid-template-columns: 1fr;
        }

        .tamu-webcam-stage {
            min-height: 200px;
        }

        .tamu-list-stats {
            grid-template-columns: 1fr 1fr;
        }

        .tamu-filter-head {
            flex-direction: column;
        }

        .tamu-filter-count {
            align-items: flex-start;
        }

        .tamu-filter-tabs {
            display: flex;
            width: 100%;
            flex-direction: column;
        }

        .tamu-filter-tab {
            width: 100%;
            text-align: center;
        }

        .tamu-filter-grid {
            grid-template-columns: 1fr;
        }

        .tamu-filter-field.is-search {
            grid-column: span 1;
        }

        .tamu-filter-reset {
            width: 100%;
        }

        .tamu-preview-card {
            grid-template-columns: 1fr;
        }

        .tamu-preview-photo {
            min-height: 215px;
            border-right: 0;
            border-bottom: 1px solid #eff6ff;
        }

        .tamu-preview-photo-placeholder {
            min-height: 215px;
        }

        .tamu-preview-footer {
            align-items: stretch;
        }

        .tamu-preview-actions {
            width: 100%;
        }

        .tamu-preview-btn {
            flex: 1 1 auto;
        }
    }

    @media (max-width: 420px) {
        .tamu-preview-summary {
            grid-template-columns: 1fr;
        }

        .tamu-preview-detail {
            flex-direction: column;
            gap: 0.1rem;
        }

        .tamu-preview-detail span {
            width: auto;
        }
    }

    /* Tema hijau elegan khusus halaman CREATE penerimaan tamu */
    .fi-resource-create-record-page {
        --tamu-green-950: #052e16;
        --tamu-green-900: #14532d;
        --tamu-green-800: #166534;
        --tamu-green-700: #15803d;
        --tamu-green-600: #16a34a;
        --tamu-green-300: #86efac;
        --tamu-green-200: #bbf7d0;
        --tamu-green-100: #dcfce7;
        --tamu-green-50: #f0fdf4;
    }

    .fi-resource-create-record-page form#form.fi-sc-form {
        --tamu-create-pad: 1rem;
        width: 100%;
        max-width: 900px;
        margin-inline: auto;
        padding: 0;
        background: #ecfdf5;
        border: 1px solid #86efac;
        border-radius: 1.25rem;
        box-shadow: 0 18px 40px -28px rgba(20, 83, 45, 0.45);
        overflow: hidden;
    }

    .fi-resource-create-record-page form#form.fi-sc-form > .fi-sc:first-of-type {
        padding: var(--tamu-create-pad) var(--tamu-create-pad) 0.75rem;
        row-gap: 0.75rem !important;
    }

    .fi-resource-create-record-page form#form.fi-sc-form > .fi-sc:last-of-type {
        padding: 0 var(--tamu-create-pad) var(--tamu-create-pad);
    }

    .fi-resource-create-record-page form#form.fi-sc-form .fi-grid-col:has(> .fi-sc-component > style:only-child) {
        display: none !important;
    }

    .fi-resource-create-record-page form#form.fi-sc-form .fi-grid-col:has(> .fi-sc-component > .tamu-hero) {
        grid-column: 1 / -1 !important;
    }

    .fi-resource-create-record-page .tamu-hero {
        width: auto;
        margin: calc(var(--tamu-create-pad) * -1) calc(var(--tamu-create-pad) * -1) 0;
        padding: 1.25rem 1.35rem;
        border: 0;
        border-radius: 0;
        background: #166534;
        background-image: none;
        box-shadow: none;
    }

    .fi-resource-create-record-page .tamu-hero::before,
    .fi-resource-create-record-page .tamu-hero::after {
        display: none;
    }

    .fi-resource-create-record-page .tamu-hero-icon {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(187, 247, 208, 0.3);
    }

    .fi-resource-create-record-page .tamu-hero-kicker {
        color: #bbf7d0;
    }

    .fi-resource-create-record-page .tamu-hero p {
        color: rgba(240, 253, 244, 0.88);
    }

    .fi-resource-create-record-page .tamu-hero-badge {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(187, 247, 208, 0.24);
        color: #f0fdf4;
    }

    .fi-resource-create-record-page .fi-sc:has(> .fi-grid-col > .fi-sc-component > .tamu-card) {
        row-gap: 0.75rem !important;
        column-gap: 0.75rem !important;
    }

    .fi-resource-create-record-page .tamu-card > .fi-section {
        position: relative;
        padding: 0;
        border-radius: 1.1rem;
        border: 1px solid #bbf7d0;
        background: #f7fdf9;
        box-shadow: 0 14px 34px -28px rgba(20, 83, 45, 0.55);
        overflow: hidden;
    }

    .fi-resource-create-record-page .tamu-card > .fi-section .fi-section-header {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        margin: 0;
        padding: 0.72rem 0.95rem;
        border: 0;
        border-bottom: 1px solid #166534;
        border-radius: 0;
        background: linear-gradient(135deg, #14532d 0%, #166534 100%);
        color: #ffffff;
        box-shadow: none;
    }

    .fi-resource-create-record-page .tamu-card > .fi-section .fi-section-header > .fi-icon {
        width: 1.2rem !important;
        height: 1.2rem !important;
        color: #bbf7d0;
        flex-shrink: 0;
        margin-top: 0.1rem;
    }

    .fi-resource-create-record-page .tamu-card > .fi-section .fi-section-header-heading {
        color: #ffffff;
        font-size: 0.84rem;
        font-weight: 800;
        letter-spacing: 0.03em;
    }

    .fi-resource-create-record-page .tamu-card > .fi-section .fi-section-header-description {
        color: rgba(240, 253, 244, 0.82);
        font-size: 0.72rem;
        line-height: 1.45;
        margin-top: 0.1rem;
    }

    .fi-resource-create-record-page .tamu-card > .fi-section .fi-section-content-ctn {
        padding: 0.85rem 0.95rem 0.9rem;
        background: transparent;
    }

    .fi-resource-create-record-page .tamu-card > .fi-section .fi-section-content {
        row-gap: 0.75rem;
    }

    .fi-resource-create-record-page .tamu-webcam-grid {
        grid-template-columns: 1fr;
    }

    .fi-resource-create-record-page .tamu-jenis-grid .fi-fo-radio-label {
        border-color: #bbf7d0;
        background: linear-gradient(180deg, #f7fdf9 0%, #ffffff 100%);
    }

    .fi-resource-create-record-page .tamu-jenis-grid .fi-fo-radio-label:hover {
        border-color: #86efac;
        box-shadow: 0 8px 18px -14px rgba(22, 163, 74, 0.45);
    }

    .fi-resource-create-record-page .tamu-jenis-grid .fi-fo-radio-label:has(input:checked) {
        border-color: #15803d;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        box-shadow: 0 12px 24px -18px rgba(21, 128, 61, 0.65);
    }

    .fi-resource-create-record-page .tamu-jenis-grid .fi-radio-input {
        accent-color: #15803d;
    }

    .fi-resource-create-record-page .tamu-jenis-grid .fi-fo-radio-label-text p {
        color: #14532d;
    }

    .fi-resource-create-record-page .tamu-jenis-grid .fi-fo-radio-label-description {
        color: #4b5563 !important;
    }

    .fi-resource-create-record-page .tamu-webcam-stage {
        border-color: #bbf7d0;
        background: radial-gradient(circle at 20% 20%, #14532d 0%, #052e16 75%);
    }

    .fi-resource-create-record-page .tamu-webcam-placeholder {
        color: #d1fae5;
    }

    .fi-resource-create-record-page .tamu-webcam-placeholder svg {
        color: #86efac;
    }

    .fi-resource-create-record-page .tamu-webcam-live {
        background: rgba(22, 163, 74, 0.86);
        color: #f0fdf4;
    }

    .fi-resource-create-record-page .tamu-webcam-live::before {
        background: #bbf7d0;
        box-shadow: 0 0 0 3px rgba(187, 247, 208, 0.25);
    }

    .fi-resource-create-record-page .tamu-webcam-side {
        border-color: #bbf7d0;
        background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
    }

    .fi-resource-create-record-page .tamu-webcam-title {
        color: #14532d;
    }

    .fi-resource-create-record-page .tamu-webcam-hint {
        color: #4b5563;
    }

    .fi-resource-create-record-page .tamu-btn-primary {
        color: #ffffff;
        background: linear-gradient(135deg, #14532d 0%, #166534 100%);
        box-shadow: 0 10px 20px -14px rgba(20, 83, 45, 0.72);
    }

    .fi-resource-create-record-page .tamu-btn-teal {
        color: #ffffff;
        background: linear-gradient(135deg, #15803d 0%, #16a34a 100%);
        box-shadow: 0 10px 20px -14px rgba(22, 163, 74, 0.65);
    }

    .fi-resource-create-record-page .tamu-btn-soft {
        color: #14532d;
        background: #ecfdf5;
        border-color: #bbf7d0;
    }

    .fi-resource-create-record-page .tamu-btn-danger {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .fi-resource-create-record-page .fi-input,
    .fi-resource-create-record-page .fi-select-input,
    .fi-resource-create-record-page .fi-textarea {
        background: #ffffff;
    }

    .fi-resource-create-record-page .fi-input:focus,
    .fi-resource-create-record-page .fi-select-input:focus,
    .fi-resource-create-record-page .fi-textarea:focus {
        border-color: #16a34a;
        --tw-ring-color: rgba(22, 163, 74, 0.16);
    }

    .fi-resource-create-record-page .fi-fo-field-label-content {
        color: #14532d;
        font-weight: 600;
    }

    .fi-resource-create-record-page .fi-fo-toggle {
        --tw-ring-color: rgba(22, 163, 74, 0.18);
    }

    .fi-resource-create-record-page .fi-fo-toggle.fi-toggle-on {
        background-color: #15803d;
    }

    .fi-resource-create-record-page .bg-primary-600 {
        background-color: #166534 !important;
        color: #ffffff !important;
    }

    .fi-resource-create-record-page .hover\:bg-primary-500:hover {
        background-color: #15803d !important;
    }

    .fi-resource-create-record-page button[type="submit"] {
        border: 1px solid #14532d !important;
        border-radius: 0.75rem !important;
        background: linear-gradient(135deg, #14532d 0%, #166534 100%) !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        box-shadow: 0 10px 20px -14px rgba(20, 83, 45, 0.75) !important;
    }

    .fi-resource-create-record-page button[type="submit"]:hover {
        background: linear-gradient(135deg, #166534 0%, #15803d 100%) !important;
    }

    .fi-resource-create-record-page .fi-ac-btn-action[type="button"] {
        border: 1px solid #bbf7d0 !important;
        border-radius: 0.75rem !important;
        background: #ecfdf5 !important;
        color: #14532d !important;
        font-weight: 600 !important;
        box-shadow: none !important;
    }

    .fi-resource-create-record-page .fi-ac-btn-action[type="button"]:hover {
        background: #dcfce7 !important;
    }

    @media (max-width: 767px) {
        .fi-resource-create-record-page form#form.fi-sc-form {
            --tamu-create-pad: 0.75rem;
        }

        .fi-resource-create-record-page .tamu-hero {
            padding: 1rem 1.05rem;
        }

        .fi-resource-create-record-page .tamu-card > .fi-section .fi-section-header {
            padding: 0.62rem 0.78rem;
        }

        .fi-resource-create-record-page .tamu-card > .fi-section .fi-section-content-ctn {
            padding: 0.75rem 0.78rem 0.8rem;
        }

        .fi-resource-create-record-page .tamu-webcam-actions .tamu-btn,
        .fi-resource-create-record-page .tamu-webcam-actions > template > div > .tamu-btn {
            flex: 1 1 auto;
        }

        .fi-resource-create-record-page .fi-ac-btn-action {
            flex: 1 1 auto;
        }
    }

    /* Bagian Tambah Anggota / QR Code - tema hijau */
    .fi-resource-create-record-page .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.tambah-anggota::data::section"]) {
        grid-column: 1 / -1 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] {
        background: #ecfdf5 !important;
        border: 1px solid #86efac !important;
        border-radius: 1.1rem !important;
        box-shadow: 0 14px 34px -28px rgba(20, 83, 45, 0.55) !important;
        overflow: hidden !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-grid.md\:fi-grid-cols {
        gap: 0.75rem !important;
        align-items: start !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-grid.md\:fi-grid-cols > .fi-grid-col:has(.tamu-qr-member-grid),
    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-grid.md\:fi-grid-cols > .fi-grid-col:has(.tamu-qr-empty) {
        grid-column: 1 / -1 !important;
    }

    @media (min-width: 768px) {
        .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-grid.md\:fi-grid-cols {
            grid-template-columns: minmax(0, 1fr) minmax(220px, 260px) !important;
            column-gap: 0.75rem !important;
            row-gap: 0.75rem !important;
        }

        .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-grid.md\:fi-grid-cols > .fi-grid-col:has(.tamu-qr-scanner) {
            align-self: end;
        }
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] > .fi-section {
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] > .fi-section .fi-section-header {
        border-bottom: 1px solid #86efac !important;
        background: #dcfce7 !important;
        background-image: none !important;
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] > .fi-section .fi-section-header-heading {
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] > .fi-section .fi-section-header-description {
        color: #166534 !important;
        opacity: 0.78;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] > .fi-section .fi-section-header > .fi-icon {
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] > .fi-section .fi-section-content-ctn {
        background: transparent !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] > .fi-section .fi-section-content {
        padding: 0 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-input-wrp {
        border: 1px solid #86efac !important;
        border-radius: 0.7rem !important;
        background: #dcfce7 !important;
        box-shadow: 0 2px 8px -6px rgba(20, 83, 45, 0.35) !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-input-wrp:focus-within {
        border-color: #166534 !important;
        box-shadow: 0 0 0 3px rgba(134, 239, 172, 0.35) !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-select-input,
    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-select-input-ctn,
    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-select-input-btn {
        background-color: #dcfce7 !important;
        border-color: #86efac !important;
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-select-input * {
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-input-wrp-actions .fi-icon-btn {
        border: 1px solid #86efac !important;
        border-radius: 0.55rem !important;
        background: #ecfdf5 !important;
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-input-wrp-actions .fi-icon-btn:hover {
        background: #dcfce7 !important;
        color: #14532d !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .fi-fo-field-label-ctn .fi-sc-text {
        display: inline-flex;
        align-items: center;
        padding: 0.22rem 0.55rem;
        border-radius: 9999px;
        background: #166534;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-scanner {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-scanner-idle {
        margin-bottom: 0.15rem;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-scan-btn {
        width: 100%;
        max-width: 100%;
        padding: 0.55rem 0.7rem;
        border: 1px solid #14532d !important;
        border-radius: 0.65rem !important;
        background-color: #166534 !important;
        background-image: none !important;
        color: #ffffff !important;
        font-weight: 700;
        line-height: 1.25;
        box-shadow: 0 6px 14px -10px rgba(20, 83, 45, 0.55);
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-scan-btn:hover {
        background-color: #14532d !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-scanner-open {
        padding: 0.6rem;
        border: 1px solid #86efac;
        border-radius: 0.8rem;
        background: #f7fdf9;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-reader {
        overflow: hidden;
        padding: 0.25rem;
        border: 1px solid #86efac !important;
        border-radius: 0.7rem;
        background: #ecfdf5;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-reader video,
    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-reader img {
        border-radius: 0.55rem;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-scanner-loading {
        color: #166534 !important;
        font-weight: 600;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-scanner-error {
        color: #b91c1c !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-close-btn {
        padding: 0.35rem 0.65rem;
        border: 1px solid #86efac !important;
        border-radius: 0.55rem !important;
        background: #ecfdf5 !important;
        color: #166534 !important;
        font-weight: 700;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-close-btn:hover {
        background: #dcfce7 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-member-grid {
        gap: 10px !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-member-card {
        padding: 10px !important;
        border-color: #86efac !important;
        border-radius: 12px !important;
        background: #f7fdf9 !important;
        box-shadow: 0 6px 14px -12px rgba(20, 83, 45, 0.45);
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-member-card svg {
        max-width: 100%;
        height: auto;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-member-title {
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-member-code {
        color: #166534 !important;
        opacity: 0.8;
    }

    .fi-resource-create-record-page .tamu-card[id="form.tambah-anggota::data::section"] .tamu-qr-empty {
        margin: 0;
        padding: 0.65rem 0.75rem;
        border: 1px dashed #86efac;
        border-radius: 0.65rem;
        background: #f7fdf9;
        color: #166534 !important;
    }

    /* Kartu QR CODE (Tamu Pribadi) */
    .fi-resource-create-record-page .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.qr-code::data::section"]) {
        grid-column: 1 / -1 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] {
        background: #f0fdf4 !important;
        border: 1px solid #86efac !important;
        border-radius: 1.1rem !important;
        box-shadow: 0 14px 34px -28px rgba(20, 83, 45, 0.55) !important;
        overflow: hidden !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] > .fi-section {
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] > .fi-section .fi-section-header {
        border-bottom: 1px solid #14532d !important;
        background: #166534 !important;
        background-image: none !important;
        color: #ffffff !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] > .fi-section .fi-section-header-heading {
        color: #ffffff !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] > .fi-section .fi-section-header-description {
        color: rgba(240, 253, 244, 0.86) !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] > .fi-section .fi-section-header > .fi-icon {
        color: #bbf7d0 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] > .fi-section .fi-section-content-ctn {
        background: transparent !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-section-content {
        padding: 0 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-layout-grid {
        display: block !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-layout-grid > .fi-sc.md\:fi-grid-cols {
        display: grid !important;
        grid-template-columns: minmax(0, 340px) minmax(0, 1fr) !important;
        gap: 1rem !important;
        align-items: stretch !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-select-col {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        min-width: 0;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-select-col .fi-fo-select-wrp {
        width: 100%;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-fo-field-label-ctn {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 0.5rem !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-fo-field-label-ctn > .fi-sc {
        margin-inline-start: auto;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-fo-field-label-ctn .fi-sc-text {
        display: inline-flex;
        align-items: center;
        padding: 0.22rem 0.55rem;
        border-radius: 9999px;
        background: #166534;
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-input-wrp {
        border: 1px solid #86efac !important;
        border-radius: 0.7rem !important;
        background: #dcfce7 !important;
        box-shadow: 0 2px 8px -6px rgba(20, 83, 45, 0.35) !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-input-wrp:focus-within {
        border-color: #166534 !important;
        box-shadow: 0 0 0 3px rgba(134, 239, 172, 0.35) !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-select-input,
    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-select-input-ctn,
    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-select-input-btn {
        background-color: #dcfce7 !important;
        border-color: #86efac !important;
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-select-input * {
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-input-wrp-actions .fi-icon-btn {
        border: 1px solid #86efac !important;
        border-radius: 0.55rem !important;
        background: #ecfdf5 !important;
        color: #166534 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .fi-input-wrp-actions .fi-icon-btn:hover {
        background: #dcfce7 !important;
        color: #14532d !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-scanner {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-scanner-idle {
        margin-bottom: 0;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-scan-btn {
        width: 100%;
        max-width: 100%;
        padding: 0.58rem 0.75rem;
        border: 1px solid #14532d !important;
        border-radius: 0.65rem !important;
        background-color: #166534 !important;
        background-image: none !important;
        color: #ffffff !important;
        font-weight: 700;
        line-height: 1.25;
        box-shadow: 0 6px 14px -10px rgba(20, 83, 45, 0.55);
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-scan-btn:hover {
        background-color: #14532d !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-scanner-open {
        padding: 0.6rem;
        border: 1px solid #86efac;
        border-radius: 0.8rem;
        background: #f7fdf9;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-reader {
        overflow: hidden;
        padding: 0.25rem;
        border: 1px solid #86efac !important;
        border-radius: 0.7rem;
        background: #ecfdf5;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-reader video,
    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-reader img {
        border-radius: 0.55rem;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-scanner-loading {
        color: #166534 !important;
        font-weight: 600;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-scanner-error {
        color: #b91c1c !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-close-btn {
        padding: 0.35rem 0.65rem;
        border: 1px solid #86efac !important;
        border-radius: 0.55rem !important;
        background: #ecfdf5 !important;
        color: #166534 !important;
        font-weight: 700;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-close-btn:hover {
        background: #dcfce7 !important;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-preview-col {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 0.9rem 1rem;
        border: 1px solid #bbf7d0;
        border-radius: 0.85rem;
        background: #f7fdf9;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-preview-col .fi-in-entry-label,
    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-preview-col .fi-in-entry-wrp-label,
    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-preview-col .fi-fo-field-label-content {
        color: #166534 !important;
        font-weight: 700;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-preview-col .text-gray-400 {
        margin: 0;
        color: #166534 !important;
        font-size: 0.8rem;
        opacity: 0.78;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-preview-col .text-warning-600 {
        margin: 0;
        color: #166534 !important;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-preview-col svg {
        display: block;
        width: 200px;
        max-width: 100%;
        height: auto;
        margin: 0.25rem auto 0;
        padding: 0.5rem;
        border: 1px solid #86efac;
        border-radius: 0.75rem;
        background: #ffffff;
        box-sizing: border-box;
    }

    @media (max-width: 767px) {
        .fi-resource-create-record-page .tamu-card[id="form.qr-code::data::section"] .tamu-qr-layout-grid > .fi-sc.md\:fi-grid-cols {
            grid-template-columns: 1fr !important;
            gap: 0.9rem !important;
        }
    }

    /* Penyusunan khusus mode ROMBONGAN pada halaman create */
    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .tamu-card > .fi-section .fi-section-header {
        min-height: 4.35rem;
        align-items: center;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .tamu-card > .fi-section .fi-section-header-text-ctn {
        min-width: 0;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .tamu-card > .fi-section .fi-section-header-description {
        max-width: 100%;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.jenis-penerimaan-tamu::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 1;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.data-utama::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 2;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.tambah-anggota::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 3;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.foto-pengunjung::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 4;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.status-menginap::data::section"]) {
        order: 5;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.inap::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 6;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.status::data::section"]) {
        order: 7;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.kendaraan::data::section"]) {
        order: 8;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.catatan::data::section"]) {
        order: 9;
    }

    @media (min-width: 768px) {
        .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="rombongan"]:checked) .tamu-card[id="form.foto-pengunjung::data::section"] .tamu-webcam-grid {
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr) !important;
        }
    }

    /* Penyusunan khusus mode PRIBADI / PERORANGAN pada halaman create */
    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .tamu-card {
        border: 1px solid #86efac !important;
        border-radius: 1.1rem !important;
        background: #ecfdf5 !important;
        box-shadow: 0 14px 34px -28px rgba(20, 83, 45, 0.55) !important;
        overflow: hidden !important;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .tamu-card > .fi-section {
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .tamu-card > .fi-section .fi-section-header {
        min-height: 4.35rem;
        align-items: center;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .tamu-card > .fi-section .fi-section-header-text-ctn {
        min-width: 0;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .tamu-card > .fi-section .fi-section-header-description {
        max-width: 100%;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .tamu-card > .fi-section .fi-section-content-ctn {
        background: transparent !important;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.jenis-penerimaan-tamu::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 1;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.data-utama::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 2;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.identitas::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 3;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.qr-code::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 4;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.foto-pengunjung::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 5;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.status-menginap::data::section"]) {
        order: 6;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.inap::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 7;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.status::data::section"]) {
        order: 8;
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-grid-col:has(> .fi-sc-component > .tamu-card[id="form.catatan::data::section"]) {
        grid-column: 1 / -1 !important;
        order: 9;
    }

    @media (min-width: 768px) {
        .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .tamu-card[id="form.foto-pengunjung::data::section"] .tamu-webcam-grid {
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr) !important;
        }
    }

    .fi-resource-create-record-page form#form.fi-sc-form:has(input[name="form.jenis_penerimaan"][value="pribadi"]:checked) .fi-sc-actions .fi-ac {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
    }
</style>
