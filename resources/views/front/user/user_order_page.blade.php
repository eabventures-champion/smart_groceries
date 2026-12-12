@extends('front.master')
@section('title')
 My Orders
@endsection
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
    /* ── Fonts ────────────────────────────────────── */
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap');

    .orders-page-bg { background: #f8fafb; }

    /* ── Premium Card Container ───────────────────── */
    .orders-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #f1f2f4;
        box-shadow: 0 4px 24px rgba(0,0,0,0.04), 0 1px 4px rgba(0,0,0,0.02);
        overflow: hidden;
    }

    /* ── Card Header ──────────────────────────────── */
    .orders-card-header {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 28px 32px 24px;
        border-bottom: 1px solid #f1f2f4;
    }
    .orders-icon-badge {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, #3bb77e 0%, #29a56c 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(59,183,126,0.25);
    }
    .orders-icon-badge i {
        font-size: 22px;
        color: #fff;
    }
    .orders-header-text h3 {
        margin: 0 0 2px;
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 22px;
        color: #253D4E;
        line-height: 1.2;
    }
    .orders-header-text p {
        margin: 0;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: #7e8a9a;
        font-weight: 500;
    }

    /* ── Desktop Table ────────────────────────────── */
    .orders-table-wrap {
        padding: 8px 0 0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .orders-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Inter', sans-serif;
    }
    .orders-table thead th {
        background: #f8f9fa;
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 12px;
        color: #7e8a9a;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 14px 20px;
        border: none;
        white-space: nowrap;
    }
    .orders-table thead th:first-child { padding-left: 32px; }
    .orders-table thead th:last-child { padding-right: 32px; text-align: right; }
    .orders-table tbody tr {
        border-bottom: 1px solid #f1f2f4;
        transition: background 0.15s ease;
    }
    .orders-table tbody tr:last-child { border-bottom: none; }
    .orders-table tbody tr:hover { background: #fafbfc; }
    .orders-table tbody td {
        padding: 16px 20px;
        font-size: 14px;
        color: #253D4E;
        font-weight: 500;
        vertical-align: middle;
        white-space: nowrap;
    }
    .orders-table tbody td:first-child { padding-left: 32px; }
    .orders-table tbody td:last-child { padding-right: 32px; text-align: right; }
    .orders-table .sn-cell {
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        color: #b0b7c3;
        font-size: 13px;
    }
    .orders-table .date-cell {
        font-weight: 500;
        color: #4a5568;
    }
    .orders-table .amount-cell {
        font-weight: 700;
        color: #3bb77e;
        font-family: 'Inter', sans-serif;
    }
    .orders-table .invoice-cell {
        font-family: 'SFMono-Regular', 'Fira Code', 'Fira Mono', 'Roboto Mono', monospace;
        font-size: 11.5px;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-block;
        font-weight: 600;
        letter-spacing: 0.3px;
        margin-top: 4px;
    }
    .orders-table .time-cell {
        font-size: 13px;
        color: #94a3b8;
        font-weight: 500;
    }

    /* ── Status Badges ────────────────────────────── */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        line-height: 1;
        white-space: nowrap;
    }
    .status-badge .badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .status-queued { background: #fef2f2; color: #dc2626; }
    .status-queued .badge-dot { background: #dc2626; }
    .status-pending { background: #fffbeb; color: #d97706; }
    .status-pending .badge-dot { background: #d97706; }
    .status-confirmed { background: #eff6ff; color: #2563eb; }
    .status-confirmed .badge-dot { background: #2563eb; }
    .status-processing { background: #f5f3ff; color: #7c3aed; }
    .status-processing .badge-dot { background: #7c3aed; }
    .status-delivering { background: #ecfdf5; color: #059669; }
    .status-delivering .badge-dot { background: #059669; }
    .status-delivered { background: #f0fdf4; color: #16a34a; }
    .status-delivered .badge-dot { background: #16a34a; }
    .status-return-pending { background: #fffbeb; color: #d97706; }
    .status-return-pending .badge-dot { background: #d97706; }
    .status-return-approved { background: #eff6ff; color: #2563eb; }
    .status-return-approved .badge-dot { background: #2563eb; }
    .status-return-denied { background: #fef2f2; color: #dc2626; }
    .status-return-denied .badge-dot { background: #dc2626; }
    .status-reviewed { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .status-reviewed i { color: #f59e0b; font-size: 11px; }
    .status-unreviewed { background: #fffbeb; color: #b45309; border: 1px dashed #fbbf24; cursor: pointer; transition: all 0.15s ease; }
    .status-unreviewed:hover { background: #fef3c7; border-style: solid; color: #92400e; }

    /* ── Action Buttons ───────────────────────────── */
    .action-btns { display: flex; align-items: center; justify-content: flex-end; gap: 6px; }
    .action-btn-view,
    .action-btn-download,
    .action-btn-confirm {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        font-size: 14px;
    }
    .action-btn-view {
        background: #3bb77e;
        color: #fff;
        box-shadow: 0 2px 8px rgba(59,183,126,0.2);
    }
    .action-btn-view:hover {
        background: #2da56e;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59,183,126,0.3);
        color: #fff;
    }
    .action-btn-download {
        background: #fff;
        color: #64748b;
        border: 1.5px solid #e2e8f0;
    }
    .action-btn-download:hover {
        background: #f8fafc;
        color: #334155;
        border-color: #cbd5e1;
        transform: translateY(-1px);
    }
    .orders-table button.action-btn-confirm {
        width: 34px;
        height: 34px;
        min-width: 34px;
        padding: 0;
        font-size: 14px;
        border: none;
        background: #3bb77e;
        color: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(59,183,126,0.2);
    }
    .orders-table button.action-btn-confirm:hover {
        background: #2da56e !important;
        background-color: #2da56e !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59,183,126,0.3);
        color: #fff;
    }
    .orders-table button.action-btn-review,
    .action-btn-review {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        min-width: 34px;
        padding: 0;
        border-radius: 10px;
        border: 1px solid #fcd34d;
        background: #fffbeb;
        color: #b45309;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .orders-table button.action-btn-review:hover,
    .action-btn-review:hover {
        background: #fef3c7 !important;
        background-color: #fef3c7 !important;
        border-color: #f59e0b;
        color: #92400e;
        transform: translateY(-1px);
    }
    .action-reviewed-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        height: 34px;
        padding: 0 10px;
        border-radius: 10px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #15803d;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .action-btn-reviewed-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        min-width: 34px;
        border-radius: 10px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #16a34a;
        font-size: 15px;
    }

    /* ── Empty State ──────────────────────────────── */
    .orders-empty {
        padding: 80px 32px;
        text-align: center;
    }
    .orders-empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #f0fdf4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }
    .orders-empty-icon i {
        font-size: 32px;
        color: #3bb77e;
    }
    .orders-empty h4 {
        font-family: 'Outfit', sans-serif;
        font-weight: 700;
        font-size: 20px;
        color: #253D4E;
        margin: 0 0 6px;
    }
    .orders-empty p {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #94a3b8;
        margin: 0;
    }

    /* ── Mobile Cards ─────────────────────────────── */
    .mobile-order-card {
        background: #fff;
        border: 1px solid #f1f2f4;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        overflow: hidden;
        margin-bottom: 16px;
        transition: box-shadow 0.2s ease;
    }
    .mobile-order-card:active { box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
    .mobile-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
        padding: 14px 18px;
        background: #f8f9fb;
        border-bottom: 1px solid #f1f2f4;
    }
    .sg-order-review-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 9px;
        border-radius: 999px;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
    }
    .sg-order-review-chip-done {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .sg-order-review-chip-done i { color: #16a34a; }
    .sg-order-review-chip-pending {
        background: #fffbeb;
        color: #b45309;
        border: 1px dashed #fbbf24;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sg-order-review-chip-pending:hover {
        background: #fef3c7;
        border-style: solid;
        color: #92400e;
    }
    .mobile-card-invoice {
        font-family: 'SFMono-Regular', 'Fira Code', 'Roboto Mono', monospace;
        font-weight: 600;
        font-size: 13px;
        color: #253D4E;
    }
    .mobile-card-time {
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        color: #94a3b8;
        font-weight: 500;
    }
    .mobile-card-body { padding: 16px 18px; }
    .mobile-card-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .mobile-card-row:last-child { margin-bottom: 0; }
    .mobile-card-label {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: #94a3b8;
        font-weight: 500;
    }
    .mobile-card-value {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        color: #253D4E;
        font-weight: 600;
    }
    .mobile-card-amount {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 15px;
        color: #3bb77e;
    }
    .mobile-card-divider {
        height: 1px;
        background: #f1f2f4;
        margin: 14px 0;
    }
    .mobile-card-actions {
        display: flex;
        gap: 8px;
    }
    .mobile-action-view,
    .mobile-action-download {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 14px;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }
    .mobile-action-view {
        background: #3bb77e;
        color: #fff;
    }
    .mobile-action-view:hover { background: #2da56e; color: #fff; }
    .mobile-action-download {
        background: #f7f8fa;
        color: #4a5568;
        border: 1.5px solid #e2e8f0;
    }
    .mobile-action-download:hover { background: #eef0f4; color: #253D4E; }
    .mobile-confirm-btn {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 10px;
        padding: 11px 14px;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 700;
        background: linear-gradient(135deg, #3bb77e 0%, #29a56c 100%);
        color: #fff;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(59,183,126,0.2);
    }
    .mobile-confirm-btn:hover {
        box-shadow: 0 4px 14px rgba(59,183,126,0.35);
    }
    .mobile-review-btn {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 10px;
        padding: 11px 14px;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 700;
        background: #fffbeb;
        color: #b45309;
        border: 1.5px solid #fcd34d;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .mobile-review-btn:hover {
        background: #fef3c7;
        border-color: #f59e0b;
    }
    .mobile-reviewed-pill {
        margin-top: 10px;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 10px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
    }

    /* ── Testimonial Star Picker Modal ─────────────── */
    body.modal-open #scrollUp {
        opacity: 0 !important;
        pointer-events: none !important;
    }
    #sgOrderTestimonialModal .modal-dialog {
        max-width: 480px;
    }
    #sgOrderTestimonialModal .sg-review-modal-content {
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22);
    }
    .sg-review-modal-header {
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
        border-bottom: 1px solid #dcfce7;
        padding: 18px 20px 15px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }
    .sg-review-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
    }
    #sgTestimonialBadge {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 4px 8px;
        border-radius: 999px;
        background: #16a34a !important;
        color: #ffffff !important;
    }
    #sgTestimonialInvoiceText {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 999px;
    }
    #sgTestimonialInvoiceText:empty {
        display: none;
    }
    #sgTestimonialModalTitle {
        font-family: 'Outfit', sans-serif;
        font-size: 19px;
        font-weight: 800;
        color: #253D4E;
        line-height: 1.25;
        margin: 0;
    }
    .sg-review-close-btn {
        width: 32px;
        height: 32px;
        min-width: 32px;
        border-radius: 50%;
        background: #f1f5f9 !important;
        color: #475569 !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .sg-review-close-btn:hover {
        background: #e2e8f0 !important;
        color: #0f172a !important;
    }
    .sg-review-modal-body {
        padding: 18px 20px;
    }
    #sgPostConfirmNotice {
        display: none;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        margin-bottom: 13px;
        border-radius: 10px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.35;
    }
    #sgPostConfirmNotice.is-visible {
        display: flex;
    }
    .sg-review-rating-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 13px 14px;
        margin-bottom: 16px;
    }
    .sg-review-rating-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }
    .sg-review-field-label {
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    #sgStarLabel {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d !important;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .sg-star-picker {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 8px;
        width: 100%;
    }
    .sg-star-btn {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 11px;
        width: 100%;
        height: 44px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        color: #cbd5e1;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sg-star-btn.is-active {
        background: #fffbeb;
        border-color: #fbbf24;
        color: #f59e0b;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.14);
    }
    .sg-review-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 7px;
    }
    #sgCommentCounter {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        font-variant-numeric: tabular-nums;
    }
    #sgTestimonialComment {
        width: 100% !important;
        min-height: 112px !important;
        height: 112px !important;
        padding: 12px 14px !important;
        border-radius: 12px !important;
        border: 1.5px solid #e2e8f0 !important;
        background: #ffffff !important;
        color: #1e293b !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 13.5px !important;
        line-height: 1.5 !important;
        resize: vertical;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    #sgTestimonialComment:focus {
        border-color: #3bb77e !important;
        box-shadow: 0 0 0 3px rgba(59, 183, 126, 0.14) !important;
        outline: none !important;
    }
    .sg-review-hint {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 8px;
        font-size: 11.5px;
        line-height: 1.45;
        color: #64748b;
    }
    .sg-review-modal-footer {
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
        padding: 14px 20px 16px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: nowrap;
    }
    .sg-review-cancel-btn {
        margin: 0 !important;
        background: #ffffff !important;
        color: #475569 !important;
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 11px !important;
        padding: 10px 18px !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        height: 42px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        white-space: nowrap !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sg-review-cancel-btn:hover {
        background: #f8fafc !important;
        border-color: #94a3b8 !important;
        color: #1e293b !important;
    }
    .sg-review-submit-btn {
        margin: 0 !important;
        background: linear-gradient(135deg, #3bb77e 0%, #29a56c 100%) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 11px !important;
        padding: 10px 22px !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        height: 42px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        white-space: nowrap !important;
        box-shadow: 0 4px 12px rgba(59, 183, 126, 0.28) !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sg-review-submit-btn:hover {
        filter: brightness(0.96);
        transform: translateY(-1px);
    }
    @media (max-width: 575.98px) {
        #sgOrderTestimonialModal .modal-dialog {
            margin: 12px auto;
            max-width: calc(100% - 24px);
            min-height: calc(100% - 24px);
        }
        #sgOrderTestimonialModal .sg-review-modal-content {
            border-radius: 18px;
            max-height: calc(100vh - 24px);
            display: flex;
            flex-direction: column;
        }
        #sgOrderTestimonialForm {
            display: flex;
            flex-direction: column;
            min-height: 0;
            overflow: hidden;
        }
        .sg-review-modal-header {
            padding: 14px 16px 12px;
        }
        #sgTestimonialModalTitle {
            font-size: 17px;
        }
        .sg-review-modal-body {
            padding: 14px 16px;
            overflow-y: auto;
        }
        .sg-review-rating-box {
            padding: 11px 12px;
            margin-bottom: 13px;
        }
        .sg-review-rating-head {
            flex-wrap: wrap;
            gap: 6px;
        }
        .sg-star-picker {
            gap: 6px;
        }
        .sg-star-btn {
            height: 42px;
            font-size: 18px;
            border-radius: 10px;
        }
        #sgTestimonialComment {
            min-height: 100px !important;
            height: 100px !important;
            padding: 10px 12px !important;
            font-size: 14px !important;
        }
        .sg-review-modal-footer {
            padding: 12px 16px 14px;
            display: grid !important;
            grid-template-columns: 1fr 1.35fr;
            gap: 10px;
            width: 100%;
        }
        .sg-review-cancel-btn,
        .sg-review-submit-btn {
            width: 100% !important;
            height: 44px !important;
            padding: 10px 12px !important;
            font-size: 13px !important;
        }
    }

    /* ── Responsive tweaks ────────────────────────── */
    @media (max-width: 767.98px) {
        .orders-card-header {
            padding: 20px 18px 18px;
            gap: 12px;
        }
        .orders-icon-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
        }
        .orders-icon-badge i { font-size: 18px; }
        .orders-header-text h3 { font-size: 18px; }
        .orders-header-text p { font-size: 12px; }
        .orders-empty { padding: 50px 20px; }
    }
</style>

<div class="page-content pt-50 pb-50 account-mobile-padding orders-page-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 m-auto">
                <div class="row">
                    @include('front.user.dashboard_sidebar_menu')
                    <div class="col-md-9">
                        <div class="orders-card">
                            {{-- Card Header --}}
                            <div class="orders-card-header">
                                <div class="orders-icon-badge">
                                    <i class="fa-solid fa-bag-shopping"></i>
                                </div>
                                <div class="orders-header-text">
                                    <h3>Your Orders</h3>
                                    <p>{{ count($orders) }} {{ Str::plural('order', count($orders)) }} placed</p>
                                </div>
                            </div>

                            @if(count($orders) > 0)
                                {{-- ═══ Desktop Table ═══ --}}
                                <div class="orders-table-wrap d-none d-md-block">
                                    <table class="orders-table">
                                        <thead>
                                            <tr>
                                                <th>S/N</th>
                                                <th>Order Placed</th>
                                                <th>Total</th>
                                                <th>Est. Delivery Date</th>
                                                <th>Order Delivered</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($orders as $key => $order)
                                            <tr>
                                                <td class="sn-cell">{{ $key + 1 }}</td>
                                                <td class="date-cell">
                                                    <div>{{ $order->created_at->format('d M Y, h:i A') }}</div>
                                                    <div><span class="invoice-cell">#{{ $order->invoice_no }}</span></div>
                                                </td>
                                                <td class="amount-cell">
                                                    <div>Gh {{ number_format($order->amount, 2) }}</div>
                                                    <div style="margin-top: 5px; display: flex; flex-wrap: wrap; gap: 4px;">
                                                        @if($order->status == 'queued')
                                                            <span class="status-badge status-queued"><span class="badge-dot"></span>Queued</span>
                                                        @elseif($order->status == 'pending')
                                                            <span class="status-badge status-pending"><span class="badge-dot"></span>Pending</span>
                                                        @elseif($order->status == 'confirmed')
                                                            <span class="status-badge status-confirmed"><span class="badge-dot"></span>Confirmed</span>
                                                        @elseif($order->status == 'processing')
                                                            <span class="status-badge status-processing"><span class="badge-dot"></span>Processing</span>
                                                        @elseif($order->status == 'delivering')
                                                            <span class="status-badge status-delivering"><span class="badge-dot"></span>Out for Delivery</span>
                                                        @elseif($order->status == 'delivered')
                                                            <span class="status-badge status-delivered"><span class="badge-dot"></span>Delivered</span>
                                                            @if($order->testimonial)
                                                                <span class="status-badge status-reviewed" title="Reviewed {{ $order->testimonial->rating }}/5 ({{ ucfirst($order->testimonial->status) }})">
                                                                    <i class="fa-solid fa-star"></i> Reviewed {{ $order->testimonial->rating }}/5
                                                                </span>
                                                            @else
                                                                <button type="button"
                                                                        class="status-badge status-unreviewed"
                                                                        onclick="openOrderTestimonialModal({{ $order->id }}, '{{ $order->invoice_no }}', false)"
                                                                        title="Click to leave a review for this order">
                                                                    <i class="fa-regular fa-star"></i> Not Reviewed
                                                                </button>
                                                            @endif
                                                            @if($order->return_order == 1)
                                                                <span class="status-badge status-return-pending"><span class="badge-dot"></span>Return Pending</span>
                                                            @elseif($order->return_order == 2)
                                                                <span class="status-badge status-return-approved"><span class="badge-dot"></span>Returned Approved</span>
                                                            @elseif($order->return_order == 3)
                                                                <span class="status-badge status-return-denied"><span class="badge-dot"></span>Return Not Approved</span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="date-cell">
                                                    @php
                                                        $estDateStr = '—';
                                                        if (!empty($order->estimated_delivery_date)) {
                                                            $estDateStr = \Carbon\Carbon::parse($order->estimated_delivery_date)->format('d M Y');
                                                        } else {
                                                            try {
                                                                $estimation = \App\Models\Order::getDeliveryEstimation($order->created_at);
                                                                $estDateStr = \Carbon\Carbon::parse($estimation['next_delivery_date'])->format('d M Y');
                                                            } catch (\Exception $e) {}
                                                        }
                                                    @endphp
                                                    {{ $estDateStr }}
                                                </td>
                                                <td class="time-cell">
                                                    @if($order->status == 'delivered' || $order->delivered_date)
                                                        @php
                                                            $deliveredDateStr = \Carbon\Carbon::parse($order->delivered_date)->format('d M Y, h:i A');
                                                            $hasEstimation = !empty($order->estimated_delivery_date);
                                                            $isEarlyOrOnTime = true;
                                                            if ($hasEstimation) {
                                                                $delivered = \Carbon\Carbon::parse($order->delivered_date)->startOfDay();
                                                                $estimated = \Carbon\Carbon::parse($order->estimated_delivery_date)->startOfDay();
                                                                $isEarlyOrOnTime = $delivered->lte($estimated);
                                                            }
                                                        @endphp
                                                        <div>{{ $deliveredDateStr }}</div>
                                                        @if($hasEstimation)
                                                            <div class="mt-1">
                                                                @if($isEarlyOrOnTime)
                                                                    <span class="badge bg-success text-white" style="font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 4px; display: inline-block;">On Time</span>
                                                                @else
                                                                    <span class="badge bg-danger text-white" style="font-size: 10px; font-weight: 600; padding: 3px 8px; border-radius: 4px; display: inline-block;">Delayed</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="action-btns">
                                                        <a title="View Details" href="{{ url('user/order_details/'.$order->id) }}" class="action-btn-view">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </a>
                                                        <a title="Download Invoice" href="{{ url('user/invoice_download/'.$order->id) }}" class="action-btn-download">
                                                            <i class="fa-solid fa-download"></i>
                                                        </a>
                                                        @if($order->status == 'delivering')
                                                        <form action="{{ route('user.confirm.delivery', $order->id) }}" method="POST" style="display:inline; margin:0;" onsubmit="return confirm('Are you sure you have received this delivery?');">
                                                            @csrf
                                                            <button type="submit" title="Confirm Receipt" aria-label="Confirm Receipt" class="action-btn-confirm">
                                                                <i class="fa-solid fa-check"></i>
                                                            </button>
                                                        </form>
                                                        @elseif($order->status == 'delivered')
                                                            @if(!$order->testimonial)
                                                                <button type="button"
                                                                        class="action-btn-review"
                                                                        onclick="openOrderTestimonialModal({{ $order->id }}, '{{ $order->invoice_no }}', false)"
                                                                        title="Leave a Review"
                                                                        aria-label="Leave a Review">
                                                                    <i class="fa-solid fa-star"></i>
                                                                </button>
                                                            @else
                                                                <span class="action-btn-reviewed-icon"
                                                                      title="Reviewed {{ $order->testimonial->rating }}/5 ({{ ucfirst($order->testimonial->status) }})"
                                                                      aria-label="Reviewed {{ $order->testimonial->rating }}/5">
                                                                    <i class="fa-solid fa-circle-check"></i>
                                                                </span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                {{-- ═══ Mobile Cards ═══ --}}
                                <div class="d-block d-md-none" style="padding: 16px;">
                                    @foreach($orders as $key => $order)
                                    <div class="mobile-order-card">
                                        <div class="mobile-card-header">
                                            <span class="mobile-card-invoice">#{{ $order->invoice_no }}</span>
                                            @if($order->status == 'delivered')
                                                @if($order->testimonial)
                                                    <span class="sg-order-review-chip sg-order-review-chip-done">
                                                        <i class="fa-solid fa-circle-check"></i> Reviewed {{ $order->testimonial->rating }}/5
                                                    </span>
                                                @else
                                                    <button type="button"
                                                            class="sg-order-review-chip sg-order-review-chip-pending"
                                                            onclick="openOrderTestimonialModal({{ $order->id }}, '{{ $order->invoice_no }}', false)">
                                                        <i class="fa-regular fa-star"></i> Not Reviewed
                                                    </button>
                                                @endif
                                            @endif
                                        </div>
                                        <div class="mobile-card-body">
                                            <div class="mobile-card-row">
                                                <span class="mobile-card-label">Order Placed</span>
                                                <span class="mobile-card-value">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                                            </div>
                                            <div class="mobile-card-row">
                                                <span class="mobile-card-label">Est. Delivery Date</span>
                                                <span class="mobile-card-value">
                                                    @php
                                                        $estDateStr = '—';
                                                        if (!empty($order->estimated_delivery_date)) {
                                                            $estDateStr = \Carbon\Carbon::parse($order->estimated_delivery_date)->format('d M Y');
                                                        } else {
                                                            try {
                                                                $estimation = \App\Models\Order::getDeliveryEstimation($order->created_at);
                                                                $estDateStr = \Carbon\Carbon::parse($estimation['next_delivery_date'])->format('d M Y');
                                                            } catch (\Exception $e) {}
                                                        }
                                                    @endphp
                                                    {{ $estDateStr }}
                                                </span>
                                            </div>
                                            @if($order->status == 'delivered' || $order->delivered_date)
                                            <div class="mobile-card-row">
                                                <span class="mobile-card-label">Order Delivered</span>
                                                <span class="mobile-card-value">
                                                    @php
                                                        $deliveredDateStr = \Carbon\Carbon::parse($order->delivered_date)->format('d M Y, h:i A');
                                                        $hasEstimation = !empty($order->estimated_delivery_date);
                                                        $isEarlyOrOnTime = true;
                                                        if ($hasEstimation) {
                                                            $delivered = \Carbon\Carbon::parse($order->delivered_date)->startOfDay();
                                                            $estimated = \Carbon\Carbon::parse($order->estimated_delivery_date)->startOfDay();
                                                            $isEarlyOrOnTime = $delivered->lte($estimated);
                                                        }
                                                    @endphp
                                                    <div>{{ $deliveredDateStr }}</div>
                                                    @if($hasEstimation)
                                                        <div style="margin-top: 4px; text-align: right;">
                                                            @if($isEarlyOrOnTime)
                                                                <span class="badge bg-success text-white" style="font-size: 9px; font-weight: 600; padding: 2px 6px; border-radius: 4px; display: inline-block;">On Time</span>
                                                            @else
                                                                <span class="badge bg-danger text-white" style="font-size: 9px; font-weight: 600; padding: 2px 6px; border-radius: 4px; display: inline-block;">Delayed</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </span>
                                            </div>
                                            @endif
                                            <div class="mobile-card-row">
                                                <span class="mobile-card-label">Total Amount</span>
                                                <span class="mobile-card-amount">Gh {{ number_format($order->amount, 2) }}</span>
                                            </div>
                                            <div class="mobile-card-row">
                                                <span class="mobile-card-label">Status</span>
                                                <div>
                                                    @if($order->status == 'queued')
                                                        <span class="status-badge status-queued"><span class="badge-dot"></span>Queued</span>
                                                    @elseif($order->status == 'pending')
                                                        <span class="status-badge status-pending"><span class="badge-dot"></span>Pending</span>
                                                    @elseif($order->status == 'confirmed')
                                                        <span class="status-badge status-confirmed"><span class="badge-dot"></span>Confirmed</span>
                                                    @elseif($order->status == 'processing')
                                                        <span class="status-badge status-processing"><span class="badge-dot"></span>Processing</span>
                                                    @elseif($order->status == 'delivering')
                                                        <span class="status-badge status-delivering"><span class="badge-dot"></span>Out for Delivery</span>
                                                    @elseif($order->status == 'delivered')
                                                        <span class="status-badge status-delivered"><span class="badge-dot"></span>Delivered</span>
                                                        @if($order->return_order == 1)
                                                            <span class="status-badge status-return-pending" style="margin-top: 4px;"><span class="badge-dot"></span>Return Pending</span>
                                                        @elseif($order->return_order == 2)
                                                            <span class="status-badge status-return-approved" style="margin-top: 4px;"><span class="badge-dot"></span>Returned Approved</span>
                                                        @elseif($order->return_order == 3)
                                                            <span class="status-badge status-return-denied" style="margin-top: 4px;"><span class="badge-dot"></span>Return Not Approved</span>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="mobile-card-divider"></div>
                                            <div class="mobile-card-actions">
                                                <a href="{{ url('user/order_details/'.$order->id) }}" class="mobile-action-view">
                                                    <i class="fa-solid fa-eye"></i> View Details
                                                </a>
                                                <a href="{{ url('user/invoice_download/'.$order->id) }}" class="mobile-action-download">
                                                    <i class="fa-solid fa-download"></i> Invoice
                                                </a>
                                            </div>
                                            @if($order->status == 'delivering')
                                            <form action="{{ route('user.confirm.delivery', $order->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Are you sure you have received this delivery?');">
                                                @csrf
                                                <button type="submit" class="mobile-confirm-btn">
                                                    <i class="fa-solid fa-check"></i> Confirm Receipt
                                                </button>
                                            </form>
                                            @elseif($order->status == 'delivered' && !$order->testimonial)
                                                <button type="button"
                                                        class="mobile-review-btn"
                                                        onclick="openOrderTestimonialModal({{ $order->id }}, '{{ $order->invoice_no }}', false)">
                                                    <i class="fa-solid fa-star"></i> Leave a Review
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                {{-- ═══ Empty State ═══ --}}
                                <div class="orders-empty">
                                    <div class="orders-empty-icon">
                                        <i class="fa-solid fa-basket-shopping"></i>
                                    </div>
                                    <h4>No orders yet</h4>
                                    <p>When you place an order, it will appear here.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Order Delivery Testimonial Modal --}}
<div class="modal fade" id="sgOrderTestimonialModal" tabindex="-1" aria-labelledby="sgTestimonialModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content sg-review-modal-content">
            <div class="sg-review-modal-header">
                <div class="sg-review-header-text">
                    <div class="sg-review-meta-row">
                        <span id="sgTestimonialBadge" class="badge bg-success">Student Feedback</span>
                        <span id="sgTestimonialInvoiceText"></span>
                    </div>
                    <h5 class="modal-title" id="sgTestimonialModalTitle">
                        Rate Your Delivered Order
                    </h5>
                </div>
                <button type="button" class="sg-review-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="sgOrderTestimonialForm" method="POST" action="">
                @csrf
                <input type="hidden" name="order_id_ctx" id="sgTestimonialOrderIdCtx" value="{{ old('order_id_ctx') }}">
                <input type="hidden" name="invoice_no_ctx" id="sgTestimonialInvoiceCtx" value="{{ old('invoice_no_ctx') }}">
                <input type="hidden" name="rating" id="sgTestimonialRatingInput" value="{{ old('rating', 5) }}">

                <div class="sg-review-modal-body">
                    <div id="sgPostConfirmNotice" role="status">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Delivery confirmed! Tell fellow students how your order went.</span>
                    </div>

                    @if($errors->has('rating') || $errors->has('comment'))
                        <div class="alert alert-danger py-2 px-3 small mb-3">
                            {{ $errors->first('rating') ?: $errors->first('comment') }}
                        </div>
                    @endif

                    <div class="sg-review-rating-box">
                        <div class="sg-review-rating-head">
                            <label class="sg-review-field-label">How was your delivery experience?</label>
                            <span id="sgStarLabel">Excellent!</span>
                        </div>
                        <div class="sg-star-picker" id="sgStarPicker" role="radiogroup" aria-label="Rating">
                            @for($star = 1; $star <= 5; $star++)
                                <button type="button" class="sg-star-btn {{ $star <= (int) old('rating', 5) ? 'is-active' : '' }}" data-star="{{ $star }}" aria-label="{{ $star }} stars">
                                    <i class="fa-solid fa-star"></i>
                                </button>
                            @endfor
                        </div>
                    </div>

                    <div>
                        <div class="sg-review-label-row">
                            <label for="sgTestimonialComment" class="sg-review-field-label">Your Review / Testimonial</label>
                        </div>
                        <textarea name="comment"
                                  id="sgTestimonialComment"
                                  class="form-control"
                                  rows="4"
                                  required
                                  placeholder="Share how fast the delivery arrived, item quality, or anything helpful for fellow students...">{{ old('comment') }}</textarea>
                        <div class="sg-review-hint">
                            <i class="fa-solid fa-shield-halved text-success" style="margin-top: 2px;"></i>
                            <span>Approved reviews appear on the homepage with your first name and campus.</span>
                        </div>
                    </div>
                </div>

                <div class="sg-review-modal-footer">
                    <button type="button" class="sg-review-cancel-btn" data-bs-dismiss="modal">Maybe Later</button>
                    <button type="submit" class="sg-review-submit-btn">
                        <i class="fa-solid fa-paper-plane"></i> Submit Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function() {
        const starLabels = {
            1: 'Poor',
            2: 'Fair',
            3: 'Good',
            4: 'Very Good',
            5: 'Excellent!'
        };

        function setRating(value) {
            const val = Math.max(1, Math.min(5, parseInt(value || 5, 10)));
            const input = document.getElementById('sgTestimonialRatingInput');
            const label = document.getElementById('sgStarLabel');
            if (input) input.value = val;
            if (label) label.textContent = starLabels[val] || 'Excellent!';
            document.querySelectorAll('#sgStarPicker .sg-star-btn').forEach(function(btn) {
                const s = parseInt(btn.getAttribute('data-star'), 10);
                btn.classList.toggle('is-active', s <= val);
            });
        }

        function updateCounter() {
            const ta = document.getElementById('sgTestimonialComment');
            const counter = document.getElementById('sgCommentCounter');
            if (ta && counter) {
                counter.textContent = ta.value.length + ' / 600';
            }
        }

        window.openOrderTestimonialModal = function(orderId, invoiceNo, isPostConfirm) {
            const form = document.getElementById('sgOrderTestimonialForm');
            const title = document.getElementById('sgTestimonialModalTitle');
            const badge = document.getElementById('sgTestimonialBadge');
            const invText = document.getElementById('sgTestimonialInvoiceText');
            const orderCtx = document.getElementById('sgTestimonialOrderIdCtx');
            const invCtx = document.getElementById('sgTestimonialInvoiceCtx');

            if (form) {
                form.action = '{{ url('user/order/testimonial') }}/' + orderId;
            }
            if (orderCtx) orderCtx.value = orderId;
            if (invCtx) invCtx.value = invoiceNo || '';
            if (badge) {
                badge.textContent = isPostConfirm ? 'Delivery Confirmed!' : 'Student Feedback';
            }
            if (title) {
                title.textContent = 'Rate Your Delivered Order';
            }
            const postNotice = document.getElementById('sgPostConfirmNotice');
            if (postNotice) {
                postNotice.classList.toggle('is-visible', Boolean(isPostConfirm));
            }
            if (invText) {
                invText.textContent = invoiceNo ? ('Order #' + invoiceNo) : '';
            }

            setRating(document.getElementById('sgTestimonialRatingInput')?.value || 5);
            updateCounter();

            const modalEl = document.getElementById('sgOrderTestimonialModal');
            if (modalEl) {
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    let instance = typeof bootstrap.Modal.getInstance === 'function'
                        ? bootstrap.Modal.getInstance(modalEl)
                        : null;
                    if (!instance) {
                        instance = new bootstrap.Modal(modalEl);
                    }
                    instance.show();
                } else if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.modal) {
                    jQuery(modalEl).modal('show');
                }
            }
        };

        function scheduleAutoOpenModal(orderId, invoiceNo, isPostConfirm) {
            const trigger = function() {
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    openOrderTestimonialModal(orderId, invoiceNo, isPostConfirm);
                    return true;
                }
                if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.modal) {
                    openOrderTestimonialModal(orderId, invoiceNo, isPostConfirm);
                    return true;
                }
                return false;
            };

            setTimeout(function() {
                if (!trigger()) {
                    window.addEventListener('load', function() {
                        setTimeout(trigger, 150);
                    }, { once: true });
                }
            }, 260);
        }

        function initOrderTestimonialUI() {
            document.querySelectorAll('#sgStarPicker .sg-star-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    setRating(this.getAttribute('data-star'));
                });
            });

            const ta = document.getElementById('sgTestimonialComment');
            if (ta) {
                ta.addEventListener('input', updateCounter);
                updateCounter();
            }

            @if(session('prompt_testimonial_order'))
                const promptOrder = @json(session('prompt_testimonial_order'));
                if (promptOrder && promptOrder.order_id) {
                    scheduleAutoOpenModal(promptOrder.order_id, promptOrder.invoice_no || '', true);
                }
            @elseif(($errors->has('rating') || $errors->has('comment')) && old('order_id_ctx'))
                scheduleAutoOpenModal(@json(old('order_id_ctx')), @json(old('invoice_no_ctx', '')), false);
            @endif
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initOrderTestimonialUI);
        } else {
            initOrderTestimonialUI();
        }
    })();
</script>

@endsection
