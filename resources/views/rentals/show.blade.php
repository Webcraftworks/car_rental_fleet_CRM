@extends('layouts.app')

@section('title', 'Rental Details | Car Rental & Fleet CRM')

@push('styles')
<style>
    .rental-finance {
        overflow: hidden;
        border-color: #e9e2e4;
        box-shadow: 0 12px 36px rgba(55, 18, 28, .07);
    }

    .rental-finance-heading,
    .rental-ledger-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .rental-finance-heading {
        padding: 22px 26px;
        border-bottom: 1px solid #eee8ea;
        background: linear-gradient(115deg, #fff 0%, #fdfafb 100%);
    }

    .rental-finance-icon,
    .rental-panel-icon,
    .rental-metric-icon {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }

    .rental-finance-icon {
        width: 46px;
        height: 46px;
        color: var(--crm-primary);
        background: var(--crm-primary-light);
        font-size: 20px;
    }

    .rental-finance-eyebrow {
        margin-bottom: 3px;
        color: var(--crm-primary);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .12em;
    }

    .rental-finance-heading h5 {
        color: #292326;
        font-size: 18px;
        font-weight: 750;
    }

    .rental-payment-status,
    .rental-ledger-type {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .rental-payment-status.is-paid,
    .rental-ledger-type.is-payment {
        color: #147548;
        border-color: #ccebd9;
        background: #effaf3;
    }

    .rental-payment-status.is-partial {
        color: #946200;
        border-color: #f0dfac;
        background: #fff9e8;
    }

    .rental-payment-status.is-due,
    .rental-ledger-type.is-refund {
        color: #a12d3c;
        border-color: #f0d2d6;
        background: #fff3f4;
    }

    .rental-finance-overview {
        display: grid;
        grid-template-columns: minmax(260px, .9fr) minmax(0, 1.6fr);
        gap: 18px;
        padding: 20px 24px;
        border-bottom: 1px solid #eee8ea;
        background: #faf9fa;
    }

    .rental-balance-card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 158px;
        padding: 20px 22px;
        border-radius: 15px;
        color: #fff;
        background: linear-gradient(130deg, #71001d 0%, #92002c 58%, #5b0017 100%);
        box-shadow: 0 10px 22px rgba(92, 0, 23, .18);
    }

    .rental-balance-label {
        color: rgba(255, 255, 255, .78);
        font-size: 12px;
        font-weight: 600;
    }

    .rental-balance-amount {
        display: block;
        margin-top: 4px;
        font-size: clamp(27px, 3vw, 36px);
        font-weight: 800;
        letter-spacing: -.04em;
        line-height: 1.15;
        overflow-wrap: anywhere;
    }

    .rental-balance-icon {
        display: inline-flex;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 12px;
        color: #fff;
        background: rgba(255, 255, 255, .12);
        font-size: 18px;
    }

    .rental-payment-progress {
        height: 7px;
        margin-top: 19px;
        overflow: hidden;
        border-radius: 99px;
        background: rgba(255, 255, 255, .2);
    }

    .rental-payment-progress span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: #fff;
    }

    .rental-balance-caption {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        margin-top: 8px;
        color: rgba(255, 255, 255, .82);
        font-size: 11px;
    }

    .rental-finance-metrics {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .rental-finance-metric {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-width: 0;
        padding: 16px 13px;
        border: 1px solid #eee8ea;
        border-radius: 13px;
        background: #fff;
    }

    .rental-metric-icon {
        width: 35px;
        height: 35px;
        color: var(--crm-primary);
        background: #f8eef1;
        font-size: 15px;
    }

    .rental-metric-icon.is-success {
        color: #16804d;
        background: #eaf7ef;
    }

    .rental-metric-icon.is-deposit {
        color: #886200;
        background: #fff7df;
    }

    .rental-finance-metric > div {
        min-width: 0;
    }

    .rental-finance-metric small {
        display: block;
        color: #777076;
        font-size: 11px;
        line-height: 1.45;
    }

    .rental-finance-metric strong {
        display: block;
        margin-top: 5px;
        color: #292326;
        font-size: clamp(16px, 1.5vw, 20px);
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .rental-finance-metric .rental-metric-note {
        margin-top: 2px;
        font-size: 10px;
    }

    .rental-price-panel,
    .rental-entry-panel {
        padding: 24px 26px;
    }

    .rental-price-panel {
        border-right: 1px solid #eee8ea;
        background: #fff;
    }

    .rental-entry-panel {
        background: #fdfcfd;
    }

    .rental-panel-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 19px;
    }

    .rental-panel-icon {
        width: 38px;
        height: 38px;
        color: #725b62;
        background: #f4eff1;
        font-size: 16px;
    }

    .rental-panel-icon.is-entry {
        color: #fff;
        background: var(--crm-primary);
    }

    .rental-panel-heading h6,
    .rental-ledger-heading h6 {
        margin: 0;
        color: #292326;
        font-size: 14px;
        font-weight: 750;
    }

    .rental-panel-heading p,
    .rental-ledger-heading p {
        margin: 3px 0 0;
        color: #858087;
        font-size: 11px;
    }

    .rental-price-lines > div {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid #f0ecee;
        color: #655e63;
        font-size: 12px;
    }

    .rental-price-lines > div:first-child {
        padding-top: 2px;
    }

    .rental-price-lines strong {
        color: #383136;
        font-size: 12px;
        font-weight: 650;
        text-align: right;
    }

    .rental-price-lines .is-discount {
        color: #16804d;
    }

    .rental-price-lines > .rental-price-total {
        margin-top: 5px;
        padding: 14px 13px;
        border: 0;
        border-radius: 10px;
        color: #3a2029;
        background: #f8eef1;
        font-size: 13px;
        font-weight: 750;
    }

    .rental-price-total strong {
        color: var(--crm-primary);
        font-size: 16px;
        font-weight: 800;
    }

    .rental-payment-form {
        padding: 17px;
        border: 1px solid #ece5e8;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(55, 18, 28, .035);
    }

    .rental-payment-form .form-label {
        margin-bottom: 6px;
        color: #51494e;
        font-size: 11px;
        font-weight: 650;
    }

    .rental-payment-form .form-control,
    .rental-payment-form .form-select {
        min-height: 41px;
        font-size: 12px;
    }

    .rental-payment-form .rental-record-button {
        min-height: 42px;
        padding-inline: 17px;
        border-radius: 9px;
    }

    .rental-ledger {
        padding: 23px 26px 25px;
        border-top: 1px solid #eee8ea;
        background: #fff;
    }

    .rental-ledger-heading {
        margin-bottom: 15px;
    }

    .rental-ledger-count {
        padding: 5px 9px;
        border-radius: 99px;
        color: #6e6268;
        background: #f5f2f3;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .rental-ledger-table {
        border: 1px solid #eee8ea;
        border-radius: 11px;
    }

    .rental-ledger-table .table {
        min-width: 950px;
    }

    .rental-ledger-table thead th {
        padding: 11px 12px;
        border-bottom: 1px solid #eae4e6;
        color: #756d72;
        background: #faf8f9;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .035em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .rental-ledger-table tbody td {
        padding: 12px;
        border-color: #f1edef;
        color: #554e53;
        font-size: 11px;
        vertical-align: middle;
    }

    .rental-ledger-type {
        padding: 5px 8px;
        font-size: 10px;
    }

    .rental-ledger-empty,
    .rental-no-payment-access {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 17px;
        border: 1px dashed #e4dce0;
        border-radius: 11px;
        background: #fcfafb;
    }

    .rental-ledger-empty > span,
    .rental-no-payment-access > span {
        display: inline-flex;
        width: 38px;
        height: 38px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        color: var(--crm-primary);
        background: #f8eef1;
        font-size: 16px;
    }

    .rental-ledger-empty strong,
    .rental-no-payment-access h6 {
        display: block;
        margin: 0 0 2px;
        color: #3c3439;
        font-size: 12px;
        font-weight: 700;
    }

    .rental-ledger-empty p,
    .rental-no-payment-access p {
        color: #817980;
        font-size: 11px;
    }

    .rental-overview-card,
    .rental-detail-card,
    .rental-terms-card {
        overflow: hidden;
        border-color: #e9e2e4;
        box-shadow: 0 9px 28px rgba(55, 18, 28, .055);
    }

    .rental-overview-card {
        position: relative;
        align-self: flex-start;
        padding: 22px;
        background: linear-gradient(150deg, #fff 0%, #fdfafb 100%);
    }

    .rental-overview-card::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        background: var(--crm-primary);
        content: "";
    }

    .rental-overview-number {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        margin-bottom: 21px;
    }

    .rental-overview-number .rental-finance-icon {
        width: 44px;
        height: 44px;
    }

    .rental-overview-number small,
    .rental-overview-label {
        display: block;
        color: #817980;
        font-size: 10px;
        font-weight: 600;
    }

    .rental-overview-number strong {
        display: block;
        margin-top: 2px;
        color: #30292e;
        font-size: 13px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .rental-overview-type {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 5px;
        color: #736a70;
        font-size: 10px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .rental-overview-divider {
        height: 1px;
        margin: 17px 0;
        background: #eee8ea;
    }

    .rental-overview-label {
        margin-bottom: 8px;
    }

    .rental-overview-card .crm-status-badge {
        padding: 7px 10px;
        font-size: 11px;
    }

    .rental-detail-card {
        padding: 21px 23px;
    }

    .rental-detail-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 17px;
    }

    .rental-detail-heading .rental-panel-icon {
        width: 39px;
        height: 39px;
    }

    .rental-detail-heading h5 {
        margin: 0;
        color: #30292e;
        font-size: 15px;
        font-weight: 750;
    }

    .rental-detail-heading p {
        margin: 3px 0 0;
        color: #817980;
        font-size: 10px;
    }

    .rental-schedule-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .rental-schedule-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-width: 0;
        padding: 12px;
        border: 1px solid #eee8ea;
        border-radius: 11px;
        background: #fff;
    }

    .rental-schedule-item-icon {
        display: inline-flex;
        width: 31px;
        height: 31px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        color: var(--crm-primary);
        background: #f8eef1;
        font-size: 13px;
    }

    .rental-schedule-item.is-return .rental-schedule-item-icon {
        color: #16804d;
        background: #eaf7ef;
    }

    .rental-schedule-item > div {
        min-width: 0;
    }

    .rental-schedule-label {
        display: block;
        color: #817980;
        font-size: 10px;
        font-weight: 600;
    }

    .rental-schedule-value {
        display: block;
        margin-top: 4px;
        color: #393237;
        font-size: 11px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .rental-schedule-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 11px;
    }

    .rental-schedule-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid #eee8ea;
        border-radius: 99px;
        color: #655d62;
        background: #faf8f9;
        font-size: 10px;
        font-weight: 600;
    }

    .rental-schedule-chip i {
        color: var(--crm-primary);
    }

    .rental-people-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .rental-person-panel {
        min-width: 0;
        padding: 14px;
        border: 1px solid #eee8ea;
        border-radius: 12px;
        background: #fff;
    }

    .rental-person-label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        color: #756d72;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .035em;
        text-transform: uppercase;
    }

    .rental-person-label i {
        color: var(--crm-primary);
        font-size: 13px;
    }

    .rental-customer-summary {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-width: 0;
    }

    .rental-customer-photo,
    .rental-customer-placeholder {
        display: inline-flex;
        width: 48px;
        height: 48px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid #eee3e7;
        border-radius: 12px;
        color: #7b6870;
        background: #f7f2f4;
    }

    .rental-customer-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .rental-customer-placeholder {
        font-size: 20px;
    }

    .rental-person-info {
        min-width: 0;
    }

    .rental-person-info > a,
    .rental-person-info > strong {
        display: inline-block;
        color: #343035;
        font-size: 12px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .rental-person-info > a:hover {
        color: var(--crm-primary);
    }

    .rental-person-info small {
        display: block;
        margin-top: 4px;
        color: #817980;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .rental-vehicle-name {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 5px;
        margin-bottom: 10px;
    }

    .rental-vehicle-name a {
        color: var(--crm-primary);
        font-size: 12px;
        font-weight: 750;
    }

    .rental-vehicle-name span {
        color: #817980;
        font-size: 10px;
    }

    .rental-vehicle-media {
        height: 150px;
        overflow: hidden;
        border: 1px solid #eee8ea;
        border-radius: 10px;
        background: #f8f6f7;
    }

    .rental-vehicle-media img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .rental-vehicle-media .carousel-indicators {
        margin-bottom: 5px;
    }

    .rental-vehicle-media .carousel-indicators button {
        width: 7px;
        height: 7px;
        border: 0;
        border-radius: 50%;
    }

    .rental-vehicle-media .carousel-control-prev,
    .rental-vehicle-media .carousel-control-next {
        width: 12%;
    }

    .rental-vehicle-placeholder {
        display: flex;
        height: 150px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 1px dashed #e4dce0;
        border-radius: 10px;
        color: #8b8288;
        background: #faf8f9;
        font-size: 10px;
    }

    .rental-vehicle-placeholder i {
        color: var(--crm-primary);
        font-size: 22px;
    }

    .rental-terms-card {
        padding: 21px 23px;
    }

    .rental-sidebar-card {
        margin-top: 14px;
        padding: 15px 16px;
    }

    .rental-sidebar-card .rental-detail-heading {
        gap: 9px;
        margin-bottom: 10px;
    }

    .rental-sidebar-card .rental-detail-heading .rental-panel-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        font-size: 13px;
    }

    .rental-sidebar-card .rental-detail-heading h5 {
        font-size: 12px;
    }

    .rental-sidebar-card .rental-detail-heading p {
        font-size: 9px;
    }

    .rental-sidebar-card .rental-terms-copy {
        font-size: 11px;
        line-height: 1.55;
    }

    .rental-sidebar-card .rental-terms-document {
        margin-top: 10px;
        padding: 8px 9px;
    }

    .rental-sidebar-card .rental-terms-document-name {
        font-size: 10px;
    }

    .rental-sidebar-card .rental-terms-document .btn {
        flex: 0 0 auto;
        font-size: 10px;
    }

    .rental-internal-note {
        color: #655d62;
        font-size: 11px;
        line-height: 1.55;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .rental-timeline-list {
        max-height: 245px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .rental-timeline-item {
        position: relative;
        display: grid;
        grid-template-columns: 20px minmax(0, 1fr);
        gap: 8px;
        padding-bottom: 12px;
    }

    .rental-timeline-item:not(:last-child)::before {
        position: absolute;
        top: 13px;
        bottom: 0;
        left: 6px;
        width: 1px;
        background: #e9e2e5;
        content: "";
    }

    .rental-timeline-dot {
        position: relative;
        z-index: 1;
        width: 13px;
        height: 13px;
        margin-top: 2px;
        border: 3px solid #f5e9ed;
        border-radius: 50%;
        background: var(--crm-primary);
    }

    .rental-timeline-event {
        color: #3c3439;
        font-size: 10px;
        font-weight: 750;
    }

    .rental-timeline-meta {
        margin-top: 2px;
        color: #8a8288;
        font-size: 9px;
    }

    .rental-timeline-message {
        margin-top: 3px;
        color: #655d62;
        font-size: 10px;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .rental-terms-copy {
        margin: 0;
        color: #655d62;
        font-size: 12px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .rental-terms-document {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 15px;
        padding: 11px 13px;
        border: 1px solid #eee8ea;
        border-radius: 10px;
        background: #fcfafb;
    }

    .rental-terms-document-name {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        color: #51494e;
        font-size: 11px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .rental-terms-document-name i {
        color: var(--crm-primary);
        font-size: 16px;
    }

    .rental-inspection-card {
        overflow: hidden;
        border-color: #e9e2e4;
        box-shadow: 0 9px 28px rgba(55, 18, 28, .055);
    }

    .rental-inspection-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 19px 23px;
        border-bottom: 1px solid #eee8ea;
        background: linear-gradient(115deg, #fff 0%, #fdfafb 100%);
    }

    .rental-inspection-title {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .rental-inspection-icon {
        display: inline-flex;
        width: 42px;
        height: 42px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: var(--crm-primary);
        background: var(--crm-primary-light);
        font-size: 18px;
    }

    .rental-inspection-title h5 {
        margin: 0;
        color: #292326;
        font-size: 15px;
        font-weight: 750;
    }

    .rental-inspection-subtitle {
        margin-top: 3px;
        color: #817980;
        font-size: 11px;
    }

    .rental-inspection-header-actions {
        display: flex;
        align-items: center;
        flex: 0 0 auto;
        gap: 8px;
    }

    .rental-inspection-header-actions .crm-secondary-btn:disabled {
        border-color: #e5dfe2;
        color: #8b8388;
        background: #f7f5f6;
        cursor: not-allowed;
        opacity: .8;
        transform: none;
        box-shadow: none;
    }

    .rental-inspection-content {
        padding: 20px 23px 23px;
    }

    .rental-inspection-facts {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .rental-inspection-fact {
        min-width: 0;
        padding: 13px 14px;
        border: 1px solid #eee8ea;
        border-radius: 11px;
        background: #fff;
    }

    .rental-inspection-fact-label {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #817980;
        font-size: 10px;
        font-weight: 600;
    }

    .rental-inspection-fact-label i {
        color: var(--crm-primary);
        font-size: 12px;
    }

    .rental-inspection-fact-value {
        display: block;
        margin-top: 6px;
        color: #332d31;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .rental-inspection-condition-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 10px;
    }

    .rental-inspection-condition {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 14px;
        border: 1px solid #eee8ea;
        border-radius: 11px;
        background: #fcfbfc;
    }

    .rental-inspection-condition.is-damage {
        border-color: #f0dfdf;
        background: #fffafa;
    }

    .rental-inspection-condition-icon {
        display: inline-flex;
        width: 30px;
        height: 30px;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        color: #71656b;
        background: #f1edef;
        font-size: 13px;
    }

    .rental-inspection-condition.is-damage .rental-inspection-condition-icon {
        color: #a12d3c;
        background: #fcebed;
    }

    .rental-inspection-condition-label {
        display: block;
        margin-bottom: 3px;
        color: #817980;
        font-size: 10px;
        font-weight: 650;
    }

    .rental-inspection-condition-value {
        color: #393237;
        font-size: 12px;
        line-height: 1.55;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .rental-inspection-accessories {
        margin-top: 16px;
    }

    .rental-inspection-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        color: #393237;
        font-size: 12px;
        font-weight: 750;
    }

    .rental-inspection-section-heading > span:first-child {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .rental-inspection-section-heading i {
        color: var(--crm-primary);
    }

    .rental-accessory-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .rental-accessory-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid #dceee3;
        border-radius: 99px;
        color: #286744;
        background: #f3fbf6;
        font-size: 10px;
        font-weight: 650;
    }

    .rental-accessory-chip i {
        font-size: 11px;
    }

    .rental-inspection-empty {
        color: #908990;
        font-size: 11px;
    }

    .rental-inspection-photos,
    .rental-inspection-charges {
        margin-top: 19px;
        padding-top: 17px;
        border-top: 1px solid #eee8ea;
    }

    .rental-inspection-photo {
        display: block;
        overflow: hidden;
        border: 1px solid #eee8ea;
        border-radius: 11px;
        background: #f8f6f7;
    }

    .rental-inspection-photo img {
        display: block;
        width: 100%;
        height: 150px;
        object-fit: cover;
        transition: transform .2s ease;
    }

    .rental-inspection-photo:hover img {
        transform: scale(1.035);
    }

    .rental-inspection-charge-total {
        color: var(--crm-primary);
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .rental-inspection-charge-table {
        overflow: hidden;
        border: 1px solid #eee8ea;
        border-radius: 10px;
    }

    .rental-inspection-charge-table .table {
        min-width: 480px;
    }

    .rental-inspection-charge-table th {
        padding: 10px 12px;
        border-bottom: 1px solid #eae4e6;
        color: #756d72;
        background: #faf8f9;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
    }

    .rental-inspection-charge-table td {
        padding: 10px 12px;
        border-color: #f1edef;
        color: #554e53;
        font-size: 11px;
    }

    @media (max-width: 991.98px) {
        .rental-finance-overview {
            grid-template-columns: 1fr;
        }

        .rental-people-grid {
            grid-template-columns: 1fr;
        }

        .rental-inspection-facts {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .rental-balance-card {
            min-height: 145px;
        }

        .rental-price-panel {
            border-right: 0;
            border-bottom: 1px solid #eee8ea;
        }
    }

    @media (max-width: 575.98px) {
        .rental-finance-heading,
        .rental-ledger-heading,
        .rental-inspection-heading {
            align-items: flex-start;
        }

        .rental-inspection-heading {
            flex-direction: column;
            padding: 16px;
        }

        .rental-inspection-header-actions {
            width: 100%;
            justify-content: space-between;
        }

        .rental-inspection-content {
            padding: 15px 16px 17px;
        }

        .rental-inspection-condition-row {
            grid-template-columns: 1fr;
        }

        .rental-inspection-photo img {
            height: 125px;
        }

        .rental-detail-card,
        .rental-terms-card {
            padding: 17px;
        }

        .rental-sidebar-card {
            padding: 14px;
        }

        .rental-schedule-grid {
            grid-template-columns: 1fr;
        }

        .rental-person-panel {
            padding: 12px;
        }

        .rental-finance-heading {
            flex-direction: column;
            padding: 18px;
        }

        .rental-finance-overview {
            gap: 12px;
            padding: 15px;
        }

        .rental-finance-metrics {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .rental-finance-metric {
            align-items: center;
            padding: 11px 12px;
        }

        .rental-finance-metric strong {
            margin-top: 1px;
            font-size: 16px;
        }

        .rental-price-panel,
        .rental-entry-panel {
            padding: 19px 16px;
        }

        .rental-payment-form {
            padding: 13px;
        }

        .rental-payment-form .rental-record-button {
            width: 100%;
        }

        .rental-ledger {
            padding: 19px 16px;
        }
    }
</style>
@endpush

@section('content')
@php
    $statusClasses = ['draft' => 'crm-status-inactive', 'confirmed' => 'crm-status-pending', 'ongoing' => 'crm-status-active', 'extended' => 'crm-status-active', 'completed' => 'crm-status-active', 'cancelled' => 'crm-status-danger', 'overdue' => 'crm-status-danger'];
    $statusHindi = ['draft' => 'मसौदा', 'confirmed' => 'पुष्ट', 'ongoing' => 'जारी', 'extended' => 'बढ़ाया गया', 'completed' => 'पूरा', 'cancelled' => 'रद्द', 'overdue' => 'अतिदेय'];
    $pickupInspection = $rental->inspections->firstWhere('phase', 'pickup');
    $returnInspection = $rental->inspections->firstWhere('phase', 'return');
    $inspectionAccessories = [
        'keys' => 'Keys',
        'spare_tire' => 'Spare tire',
        'jack' => 'Jack',
        'tool_kit' => 'Tool kit',
        'first_aid' => 'First-aid kit',
        'bonnet_interior_check' => 'Bonnet Interior Check',
        'run_test_500m' => '500 m Run Test',
        'windshield' => 'Car Windshield',
    ];
    $inspectionAccessoriesHindi = [
        'keys' => 'चाबियाँ',
        'spare_tire' => 'अतिरिक्त टायर',
        'jack' => 'जैक',
        'tool_kit' => 'टूल किट',
        'first_aid' => 'प्राथमिक उपचार किट',
        'bonnet_interior_check' => 'बोनट अंदर की जाँच',
        'run_test_500m' => '500 मीटर रन टेस्ट',
        'windshield' => 'कार विंडशील्ड',
    ];
    $vehicleImages = $rental->vehicle?->images ?? collect();
    $customerPhoto = $rental->customer?->profile_photo_path ? asset('storage/'.$rental->customer->profile_photo_path) : null;
    $editingPickup = request('edit') === 'pickup' && $pickupInspection;
    $editingReturn = request('edit') === 'return' && $returnInspection;
    $rentalPaid = $rental->payments->whereIn('category', ['rental', 'additional_charge'])->sum(fn ($payment) => $payment->transaction_type === 'refund' ? -(float) $payment->amount : (float) $payment->amount);
    $depositPaid = $rental->payments->where('category', 'security_deposit')->sum(fn ($payment) => $payment->transaction_type === 'refund' ? -(float) $payment->amount : (float) $payment->amount);
    $travelledDistance = $pickupInspection?->odometer !== null && $returnInspection?->odometer !== null ? max(0, (float) $returnInspection->odometer - (float) $pickupInspection->odometer) : null;
    $paymentStatus = (float) $rental->balance_amount <= 0 ? 'Paid' : ($rentalPaid > 0 ? 'Partially Paid' : 'Unpaid');
    $rentalPaidPercent = (float) $rental->total_amount > 0 ? min(100, max(0, ($rentalPaid / (float) $rental->total_amount) * 100)) : 0;
@endphp
<div class="container-fluid">
    <div class="crm-module-header crm-animate-fade-up">
        <div><h4 class="crm-page-title">Rental Details <span class="crm-hindi-translation">(किराये की जानकारी)</span></h4><p class="crm-page-subtitle">{{ $rental->rental_number }}</p></div>
        <div class="d-flex gap-2">
            @can('permission', 'rentals.edit')
                <a href="{{ route('rentals.edit', $rental) }}" class="btn crm-secondary-btn"><i class="bi bi-pencil me-1"></i>Edit Booking <span class="crm-hindi-translation">(बुकिंग संपादित करें)</span></a>
            @endcan
            @can('permission', 'rentals.view')
                <a href="{{ route('rentals.invoice', $rental) }}" class="btn crm-secondary-btn" target="_blank" rel="noopener"><i class="bi bi-receipt me-1"></i>Invoice</a>
            @endcan
            <a href="{{ route('rentals.index') }}" class="btn crm-primary-btn"><i class="bi bi-arrow-left me-1"></i>Back to Rentals <span class="crm-hindi-translation">(बुकिंग पर वापस)</span></a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-4">
            <div class="rental-overview-card crm-card crm-animate-fade-up">
                <div class="rental-overview-number">
                    <span class="rental-finance-icon"><i class="bi bi-calendar2-check"></i></span>
                    <div class="min-w-0">
                        <small>Booking number <span class="crm-hindi-translation">(बुकिंग नंबर)</span></small>
                        <strong>{{ $rental->rental_number }}</strong>
                        <span class="rental-overview-type"><i class="bi bi-car-front"></i>{{ ucfirst(str_replace('_', ' ', $rental->rental_type)) }} rental</span>
                    </div>
                </div>
                <div class="rental-overview-divider"></div>
                <div class="rental-overview-label">Booking status <span class="crm-hindi-translation">(बुकिंग की स्थिति)</span></div>
                <span class="crm-status-badge {{ $statusClasses[$rental->status] ?? 'crm-status-inactive' }}">
                    <span class="crm-status-dot"></span>{{ ucfirst(str_replace('_', ' ', $rental->status)) }}
                    <span class="crm-hindi-translation">({{ $statusHindi[$rental->status] ?? '' }})</span>
                </span>
            </div>
            @if($rental->terms || $rental->terms_document_path)
                <div class="rental-terms-card rental-sidebar-card crm-card crm-animate-fade-up">
                    <div class="rental-detail-heading">
                        <span class="rental-panel-icon"><i class="bi bi-file-earmark-text"></i></span>
                        <div><h5>Terms & Conditions <span class="crm-hindi-translation">(नियम और शर्तें)</span></h5><p>Booking agreement</p></div>
                    </div>
                    @if($rental->terms)<p class="rental-terms-copy">{{ $rental->terms }}</p>@endif
                    @if($rental->terms_document_path)
                        <div class="rental-terms-document">
                            <span class="rental-terms-document-name"><i class="bi bi-file-earmark-check"></i>{{ $rental->terms_document_name ?: 'Terms document' }}</span>
                            <a href="{{ route('rentals.terms-document', $rental) }}" target="_blank" rel="noopener" class="btn crm-secondary-btn btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i>Open</a>
                        </div>
                    @endif
                </div>
            @endif
            <div class="rental-terms-card rental-sidebar-card crm-card crm-animate-fade-up">
                <div class="rental-detail-heading">
                    <span class="rental-panel-icon"><i class="bi bi-sticky"></i></span>
                    <div><h5>Internal notes <span class="crm-hindi-translation">(आंतरिक टिप्पणियाँ)</span></h5></div>
                </div>
                <div class="rental-internal-note">{{ $rental->notes ?: 'No notes added.' }}</div>
            </div>
            <div class="rental-terms-card rental-sidebar-card crm-card crm-animate-fade-up">
                <div class="rental-detail-heading">
                    <span class="rental-panel-icon"><i class="bi bi-clock-history"></i></span>
                    <div><h5>Booking timeline <span class="crm-hindi-translation">(बुकिंग गतिविधियाँ)</span></h5><p>{{ $rental->histories->count() }} {{ \Illuminate\Support\Str::plural('activity', $rental->histories->count()) }}</p></div>
                </div>
                @if($rental->histories->isNotEmpty())
                    <div class="rental-timeline-list">
                        @foreach($rental->histories as $history)
                            <div class="rental-timeline-item">
                                <span class="rental-timeline-dot"></span>
                                <div>
                                    <div class="rental-timeline-event">{{ ucfirst(str_replace('_', ' ', $history->event_type)) }}</div>
                                    <div class="rental-timeline-meta">{{ $crmFormatDate($history->created_at, true, 'M d, Y H:i') }} · {{ $history->user?->name ?? 'System' }}</div>
                                    <div class="rental-timeline-message">{{ $history->message }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rental-internal-note">No booking activity yet.</div>
                @endif
            </div>
        </div>
        <div class="col-12 col-xl-8">
            <div class="rental-detail-card crm-card crm-animate-fade-up mb-4">
                <div class="rental-detail-heading">
                    <span class="rental-panel-icon"><i class="bi bi-calendar2-week"></i></span>
                    <div><h5>Rental schedule <span class="crm-hindi-translation">(किराये का समय)</span></h5><p>Pickup, return and trip details</p></div>
                </div>
                <div class="rental-schedule-grid">
                    <div class="rental-schedule-item">
                        <span class="rental-schedule-item-icon"><i class="bi bi-box-arrow-up-right"></i></span>
                        <div><span class="rental-schedule-label">Pickup <span class="crm-hindi-translation">(पिकअप)</span></span><strong class="rental-schedule-value">{{ $crmFormatDate($rental->starts_at, true, 'M d, Y H:i') }}</strong></div>
                    </div>
                    <div class="rental-schedule-item">
                        <span class="rental-schedule-item-icon"><i class="bi bi-calendar-event"></i></span>
                        <div><span class="rental-schedule-label">Expected return <span class="crm-hindi-translation">(अपेक्षित वापसी)</span></span><strong class="rental-schedule-value">{{ $crmFormatDate($rental->expected_return_at, true, 'M d, Y H:i') }}</strong></div>
                    </div>
                    <div class="rental-schedule-item is-return">
                        <span class="rental-schedule-item-icon"><i class="bi bi-box-arrow-in-left"></i></span>
                        <div><span class="rental-schedule-label">Actual return <span class="crm-hindi-translation">(वास्तविक वापसी)</span></span><strong class="rental-schedule-value">{{ $crmFormatDate($rental->actual_return_at, true, 'M d, Y H:i') ?? 'Not returned yet' }}</strong></div>
                    </div>
                    <div class="rental-schedule-item">
                        <span class="rental-schedule-item-icon"><i class="bi bi-geo-alt"></i></span>
                        <div><span class="rental-schedule-label">Pickup location <span class="crm-hindi-translation">(पिकअप स्थान)</span></span><strong class="rental-schedule-value">{{ $rental->pickup_location ?: 'Not set' }}</strong></div>
                    </div>
                    <div class="rental-schedule-item">
                        <span class="rental-schedule-item-icon"><i class="bi bi-geo-alt-fill"></i></span>
                        <div><span class="rental-schedule-label">Return location <span class="crm-hindi-translation">(वापसी स्थान)</span></span><strong class="rental-schedule-value">{{ $rental->dropoff_location ?: 'Not set' }}</strong></div>
                    </div>
                </div>
                <div class="rental-schedule-meta">
                    <span class="rental-schedule-chip"><i class="bi bi-clock-history"></i>{{ $rental->billable_units }} billable {{ \Illuminate\Support\Str::plural('unit', $rental->billable_units) }}</span>
                    @if($rental->km_limit_per_day !== null)
                        <span class="rental-schedule-chip"><i class="bi bi-speedometer2"></i>{{ number_format((float) $rental->km_limit_per_day, 2) }} km/day</span>
                        <span class="rental-schedule-chip"><i class="bi bi-signpost"></i>{{ number_format((float) $rental->total_included_km, 2) }} km included</span>
                    @endif
                </div>
            </div>
            <div class="rental-detail-card crm-card crm-animate-fade-up">
                <div class="rental-detail-heading">
                    <span class="rental-panel-icon"><i class="bi bi-people"></i></span>
                    <div><h5>Customer & Vehicle <span class="crm-hindi-translation">(ग्राहक और गाड़ी)</span></h5><p>People and vehicle linked to this booking</p></div>
                </div>
                <div class="rental-people-grid">
                    <section class="rental-person-panel" aria-label="Customer details">
                        <div class="rental-person-label"><i class="bi bi-person-vcard"></i>Customer <span class="crm-hindi-translation">(ग्राहक)</span></div>
                        <div class="rental-customer-summary">
                            @if($customerPhoto)
                                <a href="{{ $customerPhoto }}" target="_blank" rel="noopener" class="rental-customer-photo"><img src="{{ $customerPhoto }}" alt="{{ $rental->customer?->name }}"></a>
                            @else
                                <span class="rental-customer-placeholder"><i class="bi bi-person-fill"></i></span>
                            @endif
                            <div class="rental-person-info">
                                <a href="{{ route('customers.show', $rental->customer) }}">{{ $rental->customer?->name }}</a>
                                @if($rental->customer?->phone)<small><i class="bi bi-telephone me-1"></i>{{ $rental->customer->phone }}</small>@endif
                                @if($rental->customer?->email)<small><i class="bi bi-envelope me-1"></i>{{ $rental->customer->email }}</small>@endif
                                @if($rental->customer?->license_number)<small><i class="bi bi-card-text me-1"></i>DL: {{ $rental->customer->license_number }}</small>@endif
                            </div>
                        </div>
                    </section>
                    <section class="rental-person-panel" aria-label="Vehicle details">
                        <div class="rental-person-label"><i class="bi bi-car-front"></i>Vehicle <span class="crm-hindi-translation">(गाड़ी)</span></div>
                        <div class="rental-vehicle-name">
                            <a href="{{ route('vehicles.show', $rental->vehicle) }}">{{ $rental->vehicle?->name }}</a>
                            <span>· {{ $rental->vehicle?->registration_number }}</span>
                        </div>
                        @if($vehicleImages->count() > 1)
                            <div id="rentalVehicleImages{{ $rental->vehicle_id }}" class="carousel slide rental-vehicle-media" data-bs-ride="carousel" data-bs-interval="3500" data-bs-pause="hover">
                                <div class="carousel-indicators">
                                    @foreach($vehicleImages as $imageIndex => $image)
                                        <button type="button" data-bs-target="#rentalVehicleImages{{ $rental->vehicle_id }}" data-bs-slide-to="{{ $imageIndex }}" class="{{ $imageIndex === 0 ? 'active' : '' }}" aria-current="{{ $imageIndex === 0 ? 'true' : 'false' }}" aria-label="Vehicle image {{ $imageIndex + 1 }}"></button>
                                    @endforeach
                                </div>
                                <div class="carousel-inner h-100">
                                    @foreach($vehicleImages as $imageIndex => $image)
                                        <div class="carousel-item h-100 {{ $imageIndex === 0 ? 'active' : '' }}">
                                            <a href="{{ asset('storage/'.$image->path) }}" target="_blank" rel="noopener" class="d-block h-100"><img src="{{ asset('storage/'.$image->path) }}" alt="{{ $rental->vehicle?->name }} image {{ $imageIndex + 1 }}"></a>
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#rentalVehicleImages{{ $rental->vehicle_id }}" data-bs-slide="prev" aria-label="Previous vehicle image"><span class="carousel-control-prev-icon"></span></button>
                                <button class="carousel-control-next" type="button" data-bs-target="#rentalVehicleImages{{ $rental->vehicle_id }}" data-bs-slide="next" aria-label="Next vehicle image"><span class="carousel-control-next-icon"></span></button>
                            </div>
                        @elseif($vehicleImages->count() === 1)
                            <a href="{{ asset('storage/'.$vehicleImages->first()->path) }}" target="_blank" rel="noopener" class="d-block rental-vehicle-media"><img src="{{ asset('storage/'.$vehicleImages->first()->path) }}" alt="{{ $vehicleImages->first()->original_name }}"></a>
                        @else
                            <div class="rental-vehicle-placeholder"><i class="bi bi-car-front-fill"></i><span>No vehicle photo uploaded</span></div>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger crm-alert mt-4" role="alert">
            <strong>Please fix the inspection details:</strong> <span class="crm-hindi-translation">(कृपया जाँच की जानकारी ठीक करें:)</span>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if(($rental->status === 'confirmed' && !$pickupInspection) || $editingPickup)
        @if($editingPickup)
            <div class="modal fade inspection-edit-modal" id="pickupInspectionModal" tabindex="-1" aria-labelledby="pickupInspectionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="pickupInspectionModalLabel">Edit Pickup Inspection <span class="crm-hindi-translation">(पिकअप जाँच बदलें)</span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
        @else
            <div class="crm-card crm-animate-fade-up p-4 mt-4">
                <div class="crm-form-section-header mb-3"><div class="crm-form-section-icon"><i class="bi bi-box-arrow-up-right"></i></div><div><h5>Vehicle Pickup Checklist <span class="crm-hindi-translation">(गाड़ी पिकअप जाँच सूची)</span></h5><p>Record the vehicle condition and handover details before starting the rental <span class="crm-hindi-translation">(गाड़ी की स्थिति और सौंपने की जानकारी दर्ज करें)</span>.</p></div></div>
        @endif
            <form method="POST" enctype="multipart/form-data" action="{{ route('rentals.inspections.store', [$rental, 'pickup']) }}" data-inspection-form>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_happened_at">Pickup Date & Time <span class="crm-hindi-translation">(पिकअप की तारीख़ और समय)</span></label><input id="pickup_happened_at" type="text" name="happened_at" data-flatpickr data-enable-time="true" data-date-format="Y-m-d H:i" class="form-control crm-form-control" value="{{ $pickupInspection?->happened_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i') }}" autocomplete="off" required></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_location_check">Pickup Location <span class="crm-hindi-translation">(पिकअप स्थान)</span></label><input id="pickup_location_check" type="text" name="location" class="form-control crm-form-control" value="{{ $pickupInspection?->location ?? $rental->pickup_location }}" maxlength="255"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="pickup_odometer">Odometer (km) <span class="crm-hindi-translation">(ओडोमीटर)</span></label><input id="pickup_odometer" type="number" name="odometer" class="form-control crm-form-control" min="0" step="0.1" inputmode="decimal" value="{{ $pickupInspection?->odometer }}"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="pickup_fuel">Fuel Level (%) <span class="crm-hindi-translation">(ईंधन स्तर)</span></label><input id="pickup_fuel" type="number" name="fuel_level" class="form-control crm-form-control" min="0" max="100" value="{{ $pickupInspection?->fuel_level }}"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="pickup_exterior">Exterior Condition <span class="crm-hindi-translation">(बाहरी स्थिति)</span></label><select id="pickup_exterior" name="exterior_condition" class="form-select crm-form-control"><option value="good" @selected(($pickupInspection?->exterior_condition ?? 'good') === 'good')>Good (अच्छी)</option><option value="fair" @selected($pickupInspection?->exterior_condition === 'fair')>Fair (ठीक)</option><option value="poor" @selected($pickupInspection?->exterior_condition === 'poor')>Needs attention (ध्यान दें)</option></select></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_interior">Interior Condition <span class="crm-hindi-translation">(अंदरूनी स्थिति)</span></label><select id="pickup_interior" name="interior_condition" class="form-select crm-form-control"><option value="good" @selected(($pickupInspection?->interior_condition ?? 'good') === 'good')>Good (अच्छी)</option><option value="fair" @selected($pickupInspection?->interior_condition === 'fair')>Fair (ठीक)</option><option value="poor" @selected($pickupInspection?->interior_condition === 'poor')>Needs attention (ध्यान दें)</option></select></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_damage">Existing Scratches / Damage <span class="crm-hindi-translation">(पहले से मौजूद खरोंच / नुकसान)</span></label><input id="pickup_damage" type="text" name="damage_notes" class="form-control crm-form-control" value="{{ $pickupInspection?->damage_notes }}" maxlength="4000"></div>
                    <div class="col-12"><div class="form-label crm-form-label">Accessories <span class="crm-hindi-translation">(सामान)</span></div><div class="d-flex flex-wrap gap-3">@foreach($inspectionAccessories as $key => $label)<label class="form-check"><input class="form-check-input" type="checkbox" name="accessories[]" value="{{ $key }}" @checked($editingPickup && is_array($pickupInspection?->accessories) && in_array($key, $pickupInspection?->accessories))><span class="form-check-label">{{ $label }} <span class="crm-hindi-translation">({{ $inspectionAccessoriesHindi[$key] }})</span></span></label>@endforeach</div></div>
                    <div class="col-12">
                        <label class="form-label crm-form-label">Pickup Photos <span class="crm-hindi-translation">(पिकअप की तस्वीरें)</span></label>
                        @if($editingPickup && $pickupInspection->photos->isNotEmpty())
                            <div class="mb-3"><div class="small text-muted mb-2">Saved photos (click 🗑 to remove)</div><div class="row g-3" data-existing-inspection-photos>@foreach($pickupInspection->photos as $photo)<div class="col-6 col-md-3 position-relative" data-inspection-photo data-photo-id="{{ $photo->id }}"><a href="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" target="_blank" rel="noopener"><img src="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" alt="{{ $photo->original_name }}" class="crm-full-image crm-full-image--compact"></a><button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-1 me-1" data-delete-inspection-photo data-url="{{ route('rentals.inspection-photos.destroy', [$rental, $photo]) }}" aria-label="Delete photo"><i class="bi bi-trash"></i></button></div>@endforeach</div></div>
                        @endif
                        <div class="agreement-document-picker" data-image-picker tabindex="0" role="button" aria-describedby="pickupPhotosHelp">
                            <input type="file" name="photos[]" class="visually-hidden" data-image-input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                            <div class="agreement-document-picker-icon"><i class="bi bi-camera"></i></div><div class="agreement-document-picker-copy"><strong data-image-name>Drop photos here or browse <span class="crm-hindi-translation">(तस्वीरें यहाँ छोड़ें या चुनें)</span></strong><small id="pickupPhotosHelp">Up to 10 photos; 1 MB each <span class="crm-hindi-translation">(अधिकतम 10 तस्वीरें; हर एक 1 MB तक)</span></small></div>
                            <button type="button" class="btn crm-secondary-btn btn-sm" data-image-browse><i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(चुनें)</span></button>
                        </div>
                        @if($errors->has('photos.*'))<small class="invalid-feedback d-block mt-2">{{ $errors->first('photos.*') }}</small>@endif
                        <small class="small text-danger mt-2 d-none" data-image-error role="alert"></small><div class="agreement-document-preview agreement-document-preview-grid mt-3 d-none" data-image-preview aria-live="polite"></div>
                    </div>
                    <div class="col-md-6"><label class="form-check"><input class="form-check-input" type="checkbox" name="customer_acknowledged" value="1" @checked((bool) $pickupInspection?->customer_acknowledged)><span class="form-check-label">Customer confirmed vehicle condition <span class="crm-hindi-translation">(ग्राहक ने गाड़ी की स्थिति की पुष्टि की)</span></span></label></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="pickup_signature">Acknowledgement Name <span class="crm-hindi-translation">(पुष्टि करने वाले का नाम)</span></label><input id="pickup_signature" type="text" name="customer_signature_name" class="form-control crm-form-control" maxlength="255" value="{{ $pickupInspection?->customer_signature_name }}"></div>
                </div>
                <div class="crm-form-actions mt-4"><button type="submit" class="btn crm-primary-btn"><i class="bi bi-check2-circle me-1"></i>{{ $editingPickup ? 'Update Pickup Inspection' : 'Confirm Pickup & Start Rental' }} <span class="crm-hindi-translation">({{ $editingPickup ? 'पिकअप जाँच अपडेट करें' : 'पिकअप पुष्टि करें और किराया शुरू करें' }})</span></button></div>
            </form>
        @if($editingPickup)
                        </div>
                    </div>
                </div>
            </div>
        @else
            </div>
        @endif
    @endif

    @if((in_array($rental->status, ['ongoing', 'extended', 'overdue'], true) && !$returnInspection) || $editingReturn)
        @if($editingReturn)
            <div class="modal fade inspection-edit-modal" id="returnInspectionModal" tabindex="-1" aria-labelledby="returnInspectionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="returnInspectionModalLabel">Edit Return Inspection <span class="crm-hindi-translation">(वापसी जाँच बदलें)</span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
        @else
            <div class="crm-card crm-animate-fade-up p-4 mt-4">
                <div class="crm-form-section-header mb-3"><div class="crm-form-section-icon"><i class="bi bi-box-arrow-in-left"></i></div><div><h5>Vehicle Return & Settlement <span class="crm-hindi-translation">(गाड़ी वापसी और हिसाब)</span></h5><p>Inspect the return, record damage and charges, then complete the rental <span class="crm-hindi-translation">(वापसी की जाँच, नुकसान और शुल्क दर्ज करें)</span>.</p></div></div>
        @endif
            <form method="POST" enctype="multipart/form-data" action="{{ route('rentals.inspections.store', [$rental, 'return']) }}" data-inspection-form>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label crm-form-label" for="return_happened_at">Actual Return Date & Time <span class="crm-hindi-translation">(वास्तविक वापसी की तारीख़ और समय)</span></label><input id="return_happened_at" type="text" name="happened_at" data-flatpickr data-enable-time="true" data-date-format="Y-m-d H:i" class="form-control crm-form-control" value="{{ $returnInspection?->happened_at?->format('Y-m-d H:i') ?? now()->format('Y-m-d H:i') }}" autocomplete="off" required></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="return_location_check">Return Location <span class="crm-hindi-translation">(वापसी स्थान)</span></label><input id="return_location_check" type="text" name="location" class="form-control crm-form-control" value="{{ $returnInspection?->location ?? $rental->dropoff_location }}" maxlength="255"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="return_odometer">Return Odometer (km) <span class="crm-hindi-translation">(वापसी ओडोमीटर)</span></label><input id="return_odometer" type="number" name="odometer" class="form-control crm-form-control" min="0" step="0.1" inputmode="decimal" value="{{ $returnInspection?->odometer }}"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="return_fuel">Fuel Level (%) <span class="crm-hindi-translation">(ईंधन स्तर)</span></label><input id="return_fuel" type="number" name="fuel_level" class="form-control crm-form-control" min="0" max="100" value="{{ $returnInspection?->fuel_level }}"></div>
                    <div class="col-md-4"><label class="form-label crm-form-label" for="return_exterior">Exterior Condition <span class="crm-hindi-translation">(बाहरी स्थिति)</span></label><select id="return_exterior" name="exterior_condition" class="form-select crm-form-control"><option value="good" @selected(($returnInspection?->exterior_condition ?? 'good') === 'good')>Good (अच्छी)</option><option value="fair" @selected($returnInspection?->exterior_condition === 'fair')>Fair (ठीक)</option><option value="poor" @selected($returnInspection?->exterior_condition === 'poor')>Needs attention (ध्यान दें)</option></select></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="return_interior">Interior Condition <span class="crm-hindi-translation">(अंदरूनी स्थिति)</span></label><select id="return_interior" name="interior_condition" class="form-select crm-form-control"><option value="good" @selected(($returnInspection?->interior_condition ?? 'good') === 'good')>Good (अच्छी)</option><option value="fair" @selected($returnInspection?->interior_condition === 'fair')>Fair (ठीक)</option><option value="poor" @selected($returnInspection?->interior_condition === 'poor')>Needs attention (ध्यान दें)</option></select></div>
                    <div class="col-md-6"><label class="form-label crm-form-label" for="return_damage">New Damage / Fuel / Cleaning Notes <span class="crm-hindi-translation">(नया नुकसान / ईंधन / सफ़ाई विवरण)</span></label><input id="return_damage" type="text" name="damage_notes" class="form-control crm-form-control" value="{{ $returnInspection?->damage_notes }}" maxlength="4000"></div>
                    <div class="col-12"><div class="form-label crm-form-label">Returned Accessories <span class="crm-hindi-translation">(वापस मिला सामान)</span></div><div class="d-flex flex-wrap gap-3">@foreach($inspectionAccessories as $key => $label)<label class="form-check"><input class="form-check-input" type="checkbox" name="accessories[]" value="{{ $key }}" @checked(($editingReturn && is_array($returnInspection?->accessories) && in_array($key, $returnInspection?->accessories)) || (!$editingReturn && is_array($pickupInspection?->accessories) && in_array($key, $pickupInspection?->accessories)))><span class="form-check-label">{{ $label }} <span class="crm-hindi-translation">({{ $inspectionAccessoriesHindi[$key] }})</span></span></label>@endforeach</div></div>
                    <div class="col-md-6"><label class="form-check"><input class="form-check-input" type="checkbox" name="customer_acknowledged" value="1" @checked((bool) $returnInspection?->customer_acknowledged)><span class="form-check-label">Customer confirmed return condition <span class="crm-hindi-translation">(ग्राहक ने वापसी की स्थिति की पुष्टि की)</span></span></label></div>
                    <div class="col-md-6"><label class="form-check"><input class="form-check-input" type="checkbox" name="vehicle_damaged" value="1" @checked($returnInspection?->vehicle_damaged)><span class="form-check-label">Keep vehicle blocked for damage <span class="crm-hindi-translation">(नुकसान के कारण गाड़ी रोकें)</span></span></label></div>
                    <div class="col-12">
                        <label class="form-label crm-form-label">Return Photos <span class="crm-hindi-translation">(वापसी की तस्वीरें)</span></label>
                        @if($editingReturn && $returnInspection->photos->isNotEmpty())
                            <div class="mb-3"><div class="small text-muted mb-2">Saved photos (click 🗑 to remove)</div><div class="row g-3" data-existing-inspection-photos>@foreach($returnInspection->photos as $photo)<div class="col-6 col-md-3 position-relative" data-inspection-photo data-photo-id="{{ $photo->id }}"><a href="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" target="_blank" rel="noopener"><img src="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" alt="{{ $photo->original_name }}" class="crm-full-image crm-full-image--compact"></a><button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 mt-1 me-1" data-delete-inspection-photo data-url="{{ route('rentals.inspection-photos.destroy', [$rental, $photo]) }}" aria-label="Delete photo"><i class="bi bi-trash"></i></button></div>@endforeach</div></div>
                        @endif
                        <div class="agreement-document-picker" data-image-picker tabindex="0" role="button" aria-describedby="returnPhotosHelp">
                            <input type="file" name="photos[]" class="visually-hidden" data-image-input accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
                            <div class="agreement-document-picker-icon"><i class="bi bi-camera"></i></div><div class="agreement-document-picker-copy"><strong data-image-name>Drop photos here or browse <span class="crm-hindi-translation">(तस्वीरें यहाँ छोड़ें या चुनें)</span></strong><small id="returnPhotosHelp">Up to 10 photos; 1 MB each <span class="crm-hindi-translation">(अधिकतम 10 तस्वीरें; हर एक 1 MB तक)</span></small></div>
                            <button type="button" class="btn crm-secondary-btn btn-sm" data-image-browse><i class="bi bi-folder2-open me-1"></i>Browse <span class="crm-hindi-translation">(चुनें)</span></button>
                        </div>
                        @if($errors->has('photos.*'))<small class="invalid-feedback d-block mt-2">{{ $errors->first('photos.*') }}</small>@endif
                        <small class="small text-danger mt-2 d-none" data-image-error role="alert"></small><div class="agreement-document-preview agreement-document-preview-grid mt-3 d-none" data-image-preview aria-live="polite"></div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2"><div><strong>Additional Charges ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(अतिरिक्त शुल्क)</span></strong><div class="small text-muted">Late fee is added automatically from the saved daily rate. <span class="crm-hindi-translation">(देरी का शुल्क तय दैनिक दर से अपने-आप जुड़ेगा।)</span></div></div><button type="button" class="btn crm-secondary-btn vehicle-document-add-button" data-add-rental-charge aria-label="Add charge / शुल्क जोड़ें" title="Add charge"><i class="bi bi-plus-lg" aria-hidden="true"></i></button></div>
                        <div data-rental-charge-rows data-next-index="1">
                            <div class="row g-2 align-items-end mb-2 rental-charge-row">
                                <div class="col-12 col-md-3"><label class="form-label crm-form-label">Type <span class="crm-hindi-translation">(प्रकार)</span></label><select name="charges[0][charge_type]" class="form-select crm-form-control"><option value="" selected disabled>Select type (प्रकार चुनें)</option><option value="damage">Damage (नुकसान)</option><option value="fuel">Fuel (ईंधन)</option><option value="cleaning">Cleaning (सफ़ाई)</option><option value="traffic_fine">Traffic fine (जुर्माना)</option><option value="other">Other (अन्य)</option></select></div>
                                <div class="col-12 col-md-6"><label class="form-label crm-form-label">Description <span class="crm-hindi-translation">(विवरण)</span></label><input type="text" name="charges[0][description]" class="form-control crm-form-control" maxlength="255"></div>
                                <div class="col-8 col-md-2"><label class="form-label crm-form-label">Amount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(राशि)</span></label><input type="number" name="charges[0][amount]" class="form-control crm-form-control" min="0.01" step="0.01"></div>
                                <div class="col-4 col-md-1"><label class="form-label crm-form-label">&nbsp;</label><button type="button" class="btn btn-outline-danger" data-remove-rental-charge aria-label="Remove charge / शुल्क हटाएँ" title="Remove charge"><i class="bi bi-trash" aria-hidden="true"></i></button></div>
                            </div>
                        </div>
                        <template data-rental-charge-template><div class="row g-2 align-items-end mb-2 rental-charge-row">
                            <div class="col-12 col-md-3"><label class="form-label crm-form-label">Type <span class="crm-hindi-translation">(प्रकार)</span></label><select name="charges[__INDEX__][charge_type]" class="form-select crm-form-control"><option value="" selected disabled>Select type (प्रकार चुनें)</option><option value="damage">Damage (नुकसान)</option><option value="fuel">Fuel (ईंधन)</option><option value="cleaning">Cleaning (सफ़ाई)</option><option value="traffic_fine">Traffic fine (जुर्माना)</option><option value="other">Other (अन्य)</option></select></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label">Description <span class="crm-hindi-translation">(विवरण)</span></label><input type="text" name="charges[__INDEX__][description]" class="form-control crm-form-control" maxlength="255"></div>
                            <div class="col-8 col-md-2"><label class="form-label crm-form-label">Amount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(राशि)</span></label><input type="number" name="charges[__INDEX__][amount]" class="form-control crm-form-control" min="0.01" step="0.01"></div>
                            <div class="col-4 col-md-1"><label class="form-label crm-form-label">&nbsp;</label><button type="button" class="btn btn-outline-danger" data-remove-rental-charge aria-label="Remove charge / शुल्क हटाएँ" title="Remove charge"><i class="bi bi-trash" aria-hidden="true"></i></button></div>
                        </div></template>
                        <div class="small text-muted mt-2">Estimated late fee: <strong data-late-fee-preview>{{ $crmCurrencySymbol }}0.00</strong></div>
                    </div>
                </div>
                <div class="crm-form-actions mt-4"><button type="submit" class="btn crm-primary-btn"><i class="bi bi-check2-circle me-1"></i>{{ $editingReturn ? 'Update Return Inspection' : 'Complete Return & Settle' }} <span class="crm-hindi-translation">({{ $editingReturn ? 'वापसी जाँच अपडेट करें' : 'वापसी पूरी करें और हिसाब निपटाएँ' }})</span></button></div>
            </form>
        @if($editingReturn)
                        </div>
                    </div>
                </div>
            </div>
        @else
            </div>
        @endif
    @endif

    @foreach($rental->inspections as $inspection)
        <div class="rental-inspection-card crm-card crm-animate-fade-up mt-4">
            <div class="rental-inspection-heading">
                <div class="rental-inspection-title">
                    <span class="rental-inspection-icon"><i class="bi {{ $inspection->phase === 'return' ? 'bi-box-arrow-in-left' : 'bi-box-arrow-up-right' }}"></i></span>
                    <div>
                        <h5>{{ ucfirst($inspection->phase) }} Inspection <span class="crm-hindi-translation">({{ $inspection->phase === 'pickup' ? 'पिकअप जाँच' : 'वापसी जाँच' }})</span></h5>
                        <div class="rental-inspection-subtitle">{{ $inspection->phase === 'return' ? 'Vehicle return condition & handover summary' : 'Vehicle pickup condition & handover summary' }}</div>
                    </div>
                </div>
                <div class="rental-inspection-header-actions">
                    <a href="{{ route('rentals.show', [$rental, 'edit' => $inspection->phase]) }}" class="btn crm-secondary-btn btn-sm"><i class="bi bi-pencil me-1"></i>Edit Inspection <span class="crm-hindi-translation">(जाँच बदलें)</span></a>
                </div>
            </div>
            <div class="rental-inspection-content">
                <div class="rental-inspection-facts">
                    <div class="rental-inspection-fact">
                        <span class="rental-inspection-fact-label"><i class="bi bi-calendar3"></i>Date & Time <span class="crm-hindi-translation">(तारीख़ और समय)</span></span>
                        <strong class="rental-inspection-fact-value">{{ $crmFormatDate($inspection->happened_at, true, 'M d, Y H:i') }}</strong>
                    </div>
                    <div class="rental-inspection-fact">
                        <span class="rental-inspection-fact-label"><i class="bi bi-speedometer2"></i>Odometer <span class="crm-hindi-translation">(ओडोमीटर)</span></span>
                        <strong class="rental-inspection-fact-value">{{ $inspection->odometer ?? '—' }}{{ $inspection->odometer !== null ? ' km' : '' }}</strong>
                    </div>
                    <div class="rental-inspection-fact">
                        <span class="rental-inspection-fact-label"><i class="bi bi-fuel-pump"></i>Fuel level <span class="crm-hindi-translation">(ईंधन)</span></span>
                        <strong class="rental-inspection-fact-value">{{ $inspection->fuel_level !== null ? $inspection->fuel_level.'%' : '—' }}</strong>
                    </div>
                    <div class="rental-inspection-fact">
                        <span class="rental-inspection-fact-label"><i class="bi bi-geo-alt"></i>Location <span class="crm-hindi-translation">(स्थान)</span></span>
                        <strong class="rental-inspection-fact-value">{{ $inspection->location ?: '—' }}</strong>
                    </div>
                    @if($inspection->phase === 'return' && $travelledDistance !== null)
                        <div class="rental-inspection-fact">
                            <span class="rental-inspection-fact-label"><i class="bi bi-signpost-split"></i>Travelled distance <span class="crm-hindi-translation">(चली दूरी)</span></span>
                            <strong class="rental-inspection-fact-value">{{ number_format($travelledDistance, 1) }} km</strong>
                        </div>
                    @endif
                </div>
                <div class="rental-inspection-condition-row">
                    <div class="rental-inspection-condition">
                        <span class="rental-inspection-condition-icon"><i class="bi bi-car-front"></i></span>
                        <div>
                            <span class="rental-inspection-condition-label">Exterior / Interior <span class="crm-hindi-translation">(बाहरी / अंदरूनी स्थिति)</span></span>
                            <div class="rental-inspection-condition-value">{{ ucfirst($inspection->exterior_condition ?: '—') }} <span class="text-muted">/</span> {{ ucfirst($inspection->interior_condition ?: '—') }}</div>
                        </div>
                    </div>
                    <div class="rental-inspection-condition is-damage">
                        <span class="rental-inspection-condition-icon"><i class="bi bi-exclamation-diamond"></i></span>
                        <div>
                            <span class="rental-inspection-condition-label">Damage notes <span class="crm-hindi-translation">(नुकसान का विवरण)</span></span>
                            <div class="rental-inspection-condition-value">{{ $inspection->damage_notes ?: 'No damage reported' }}</div>
                        </div>
                    </div>
                </div>
                <div class="rental-inspection-accessories">
                    <div class="rental-inspection-section-heading"><span><i class="bi bi-tools"></i>Accessories <span class="crm-hindi-translation">(सामान)</span></span></div>
                    @if(is_array($inspection->accessories) && count($inspection->accessories))
                        <div class="rental-accessory-list">
                            @foreach($inspection->accessories as $accessory)
                                <span class="rental-accessory-chip"><i class="bi bi-check-circle-fill"></i>{{ $inspectionAccessories[$accessory] ?? $accessory }}</span>
                            @endforeach
                        </div>
                    @else
                        <div class="rental-inspection-empty">No accessories recorded</div>
                    @endif
                </div>
                @if($inspection->photos->isNotEmpty())
                    <div class="rental-inspection-photos">
                        <div class="rental-inspection-section-heading"><span><i class="bi bi-images"></i>{{ ucfirst($inspection->phase) }} photos <span class="crm-hindi-translation">(तस्वीरें)</span></span><span class="rental-ledger-count">{{ $inspection->photos->count() }} {{ \Illuminate\Support\Str::plural('photo', $inspection->photos->count()) }}</span></div>
                        <div class="row g-3">
                            @foreach($inspection->photos as $photo)
                                <div class="col-6 col-sm-4 col-lg-3">
                                    <a href="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" target="_blank" rel="noopener" class="rental-inspection-photo">
                                        <img src="{{ route('rentals.inspection-photos.show', [$rental, $photo]) }}" alt="{{ $photo->original_name }}" loading="lazy">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if($inspection->charges->isNotEmpty())
                    <div class="rental-inspection-charges">
                        <div class="rental-inspection-section-heading">
                            <span><i class="bi bi-receipt"></i>Additional charges <span class="crm-hindi-translation">(अतिरिक्त शुल्क)</span></span>
                            <span class="rental-inspection-charge-total">{{ $crmCurrencySymbol }}{{ number_format((float) $inspection->charges->sum('amount'), 2) }}</span>
                        </div>
                        <div class="table-responsive rental-inspection-charge-table">
                            <table class="table align-middle mb-0">
                                <thead><tr><th>Charge <span class="crm-hindi-translation">(शुल्क)</span></th><th>Description <span class="crm-hindi-translation">(विवरण)</span></th><th class="text-end">Amount ({{ $crmCurrencySymbol }})</th></tr></thead>
                                <tbody>
                                    @foreach($inspection->charges as $charge)
                                        <tr><td class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $charge->charge_type)) }}</td><td>{{ $charge->description ?: '—' }}</td><td class="text-end fw-semibold">{{ $crmCurrencySymbol }}{{ number_format((float) $charge->amount, 2) }}</td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endforeach

    <section class="rental-finance crm-card crm-animate-fade-up mt-4" aria-labelledby="rentalFinanceTitle">
        <div class="rental-finance-heading">
            <div class="d-flex align-items-center gap-3">
                <span class="rental-finance-icon"><i class="bi bi-wallet2"></i></span>
                <div>
                    <div class="rental-finance-eyebrow">BOOKING FINANCIALS</div>
                    <h5 id="rentalFinanceTitle" class="mb-0">Payments & Pricing <span class="crm-hindi-translation">(भुगतान और कीमत)</span></h5>
                </div>
            </div>
            <span class="rental-payment-status {{ $paymentStatus === 'Paid' ? 'is-paid' : ($paymentStatus === 'Partially Paid' ? 'is-partial' : 'is-due') }}">
                <i class="bi {{ $paymentStatus === 'Paid' ? 'bi-check-circle-fill' : 'bi-clock-fill' }}"></i>
                {{ $paymentStatus }}
                <span class="crm-hindi-translation">({{ $paymentStatus === 'Paid' ? 'पूरा भुगतान' : ($paymentStatus === 'Partially Paid' ? 'आंशिक भुगतान' : 'भुगतान बाकी') }})</span>
            </span>
        </div>

        <div class="rental-finance-overview">
            <div class="rental-balance-card">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <div class="rental-balance-label">Balance due <span class="crm-hindi-translation">(बाकी राशि)</span></div>
                        <strong class="rental-balance-amount" data-rental-balance>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->balance_amount, 2) }}</strong>
                    </div>
                    <span class="rental-balance-icon"><i class="bi bi-receipt-cutoff"></i></span>
                </div>
                <div class="rental-payment-progress" role="progressbar" aria-label="Rental amount paid" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) round($rentalPaidPercent) }}">
                    <span style="width: {{ $rentalPaidPercent }}%"></span>
                </div>
                <div class="rental-balance-caption">
                    <span>{{ $crmCurrencySymbol }}{{ number_format($rentalPaid, 2) }} received</span>
                    <span>of {{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</span>
                </div>
            </div>
            <div class="rental-finance-metrics">
                <div class="rental-finance-metric">
                    <span class="rental-metric-icon"><i class="bi bi-cash-stack"></i></span>
                    <div><small>Rental total <span class="crm-hindi-translation">(कुल किराया)</span></small><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</strong></div>
                </div>
                <div class="rental-finance-metric">
                    <span class="rental-metric-icon is-success"><i class="bi bi-check2-circle"></i></span>
                    <div><small>Rental received <span class="crm-hindi-translation">(प्राप्त किराया)</span></small><strong>{{ $crmCurrencySymbol }}{{ number_format($rentalPaid, 2) }}</strong></div>
                </div>
                <div class="rental-finance-metric">
                    <span class="rental-metric-icon is-deposit"><i class="bi bi-shield-check"></i></span>
                    <div><small>Deposit held <span class="crm-hindi-translation">(जमा जमानत)</span></small><strong>{{ $crmCurrencySymbol }}{{ number_format($depositPaid, 2) }}</strong><small class="rental-metric-note">of {{ $crmCurrencySymbol }}{{ number_format((float) $rental->security_deposit, 2) }} deposit</small></div>
                </div>
            </div>
        </div>

        <div class="row g-0 rental-finance-details">
            <div class="col-12 col-xl-5 rental-price-panel">
                <div class="rental-panel-heading">
                    <span class="rental-panel-icon"><i class="bi bi-calculator"></i></span>
                    <div><h6>Price breakdown <span class="crm-hindi-translation">(कीमत का विवरण)</span></h6><p>How this booking total is calculated</p></div>
                </div>
                <div class="rental-price-lines">
                    <div><span>Rate × billable units</span><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->rate, 2) }} × {{ $rental->billable_units }}</strong></div>
                    <div><span>Base amount</span><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->base_amount, 2) }}</strong></div>
                    <div><span>Discount</span><strong class="{{ (float) $rental->discount > 0 ? 'is-discount' : '' }}">− {{ $crmCurrencySymbol }}{{ number_format((float) $rental->discount, 2) }}</strong></div>
                    <div><span>Additional charges</span><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->additional_charges, 2) }}</strong></div>
                    <div><span>Tax</span><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->tax_amount, 2) }}</strong></div>
                    <div class="rental-price-total"><span>Total rental</span><strong>{{ $crmCurrencySymbol }}{{ number_format((float) $rental->total_amount, 2) }}</strong></div>
                </div>
            </div>

            <div class="col-12 col-xl-7 rental-entry-panel">
                @can('permission', 'rentals.payments')
                    <div class="rental-panel-heading">
                        <span class="rental-panel-icon is-entry"><i class="bi bi-plus-lg"></i></span>
                        <div><h6>Record a transaction <span class="crm-hindi-translation">(नया लेन-देन)</span></h6><p>Add a payment, deposit, or refund to the ledger</p></div>
                    </div>
                    <form method="POST" action="{{ route('rentals.payments.store', $rental) }}" data-rental-payment-form class="rental-payment-form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label" for="payment_transaction_type">Transaction <span class="crm-hindi-translation">(लेन-देन)</span></label><select id="payment_transaction_type" name="transaction_type" class="form-select crm-form-control" required><option value="payment">Payment (भुगतान)</option><option value="refund">Refund (वापसी)</option></select></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label" for="payment_category">Category <span class="crm-hindi-translation">(श्रेणी)</span></label><select id="payment_category" name="category" class="form-select crm-form-control" required><option value="rental">Rental (किराया)</option><option value="security_deposit">Security deposit (जमानत)</option><option value="additional_charge">Extra charge (अतिरिक्त शुल्क)</option></select></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label" for="payment_amount">Amount ({{ $crmCurrencySymbol }}) <span class="crm-hindi-translation">(राशि)</span></label><input id="payment_amount" type="number" name="amount" class="form-control crm-form-control" min="0.01" step="0.01" placeholder="0.00" required></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label" for="payment_method">Payment method <span class="crm-hindi-translation">(भुगतान का माध्यम)</span></label><select id="payment_method" name="payment_method" class="form-select crm-form-control" required><option value="cash">Cash (नकद)</option><option value="bank_transfer">Bank transfer (बैंक)</option><option value="card">Card (कार्ड)</option><option value="upi">UPI</option><option value="cheque">Cheque (चेक)</option><option value="other">Other (अन्य)</option></select></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label" for="payment_date">Date & time <span class="crm-hindi-translation">(तारीख़ और समय)</span></label><input id="payment_date" type="text" name="payment_date" data-flatpickr data-enable-time="true" data-date-format="Y-m-d H:i" class="form-control crm-form-control" value="{{ now()->format('Y-m-d H:i') }}" autocomplete="off" required></div>
                            <div class="col-12 col-md-6"><label class="form-label crm-form-label" for="payment_reference">Reference <span class="crm-hindi-translation">(संदर्भ)</span></label><input id="payment_reference" type="text" name="reference" class="form-control crm-form-control" maxlength="120" placeholder="Optional transaction reference"></div>
                            <div class="col-12"><label class="form-label crm-form-label" for="payment_notes">Notes <span class="crm-hindi-translation">(टिप्पणी)</span></label><input id="payment_notes" type="text" name="notes" class="form-control crm-form-control" maxlength="1000" placeholder="Add a note (optional)"></div>
                            <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <small class="text-muted"><i class="bi bi-shield-check me-1"></i>Every transaction is saved in the booking ledger.</small>
                                <button type="submit" class="btn crm-primary-btn rental-record-button"><i class="bi bi-check2-circle me-1"></i>Record transaction <span class="crm-hindi-translation">(दर्ज करें)</span></button>
                            </div>
                        </div>
                        <div class="small text-danger mt-2 d-none" data-payment-error role="alert"></div>
                    </form>
                @else
                    <div class="rental-no-payment-access">
                        <span><i class="bi bi-lock"></i></span>
                        <div><h6>Transaction entry is restricted</h6><p class="mb-0">You can view the booking financials and transaction history.</p></div>
                    </div>
                @endcan
            </div>
        </div>

        <div class="rental-ledger">
            <div class="rental-ledger-heading">
                <div><h6>Transaction history <span class="crm-hindi-translation">(लेन-देन इतिहास)</span></h6><p class="mb-0">Payments, deposits and refunds recorded for this booking</p></div>
                <span class="rental-ledger-count">{{ $rental->payments->count() }} {{ \Illuminate\Support\Str::plural('transaction', $rental->payments->count()) }}</span>
            </div>
            @if($rental->payments->isNotEmpty())
                <div class="table-responsive rental-ledger-table"><table class="table align-middle mb-0"><thead><tr><th>Transaction</th><th>Date</th><th>Type</th><th>Category</th><th>Method</th><th>Reference</th><th class="text-end">Amount ({{ $crmCurrencySymbol }})</th><th>Recorded by</th></tr></thead><tbody>
                    @foreach($rental->payments as $payment)
                        <tr>
                            <td><strong>{{ $payment->payment_number }}</strong></td>
                            <td>{{ $crmFormatDate($payment->payment_date, true, 'M d, Y H:i') }}</td>
                            <td><span class="rental-ledger-type {{ $payment->transaction_type === 'refund' ? 'is-refund' : 'is-payment' }}"><i class="bi {{ $payment->transaction_type === 'refund' ? 'bi-arrow-return-left' : 'bi-arrow-down-left' }}"></i>{{ ucfirst($payment->transaction_type) }}</span></td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->category)) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td>{{ $payment->reference ?: '—' }}</td>
                            <td class="text-end fw-semibold {{ $payment->transaction_type === 'refund' ? 'text-danger' : '' }}">{{ $payment->transaction_type === 'refund' ? '−' : '' }}{{ $crmCurrencySymbol }}{{ number_format((float) $payment->amount, 2) }}</td>
                            <td>{{ $payment->user?->name ?? 'System' }}</td>
                        </tr>
                    @endforeach
                </tbody></table></div>
            @else
                <div class="rental-ledger-empty"><span><i class="bi bi-receipt"></i></span><div><strong>No transactions yet</strong><p class="mb-0">Recorded payments and refunds will appear here.</p></div></div>
            @endif
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());

    function cleanupEditParams(url) {
        try {
            const u = new URL(url, window.location.origin);
            ['edit'].forEach(function (p) { u.searchParams.delete(p); });
            return u.toString();
        } catch (_) {
            return url;
        }
    }

    const inspectionEditModal = document.querySelector('.inspection-edit-modal');
    if (inspectionEditModal) {
        document.body.append(inspectionEditModal);
        const modalInstance = bootstrap.Modal.getOrCreateInstance(inspectionEditModal);
        inspectionEditModal.addEventListener('hidden.bs.modal', function () {
            const cleanHref = cleanupEditParams(window.location.href);
            if (history.replaceState && cleanHref !== window.location.href) {
                history.replaceState(null, '', cleanHref);
            }
            inspectionEditModal.remove();
        });
        modalInstance.show();
    }

    const inspectionForms = document.querySelectorAll('[data-inspection-form]');

    inspectionForms.forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const submitButton = form.querySelector('button[type="submit"]');
            const originalLabel = submitButton?.innerHTML;
            if (submitButton) { submitButton.disabled = true; submitButton.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Saving...'; }
            try {
                const response = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form) });
                const data = await response.json();
                if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Unable to save inspection.');
                const cleanHref = cleanupEditParams(window.location.href);
                const refreshed = await fetch(cleanHref, { headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' } });
                const html = await refreshed.text();
                const parsed = new DOMParser().parseFromString(html, 'text/html');
                const updatedMain = parsed.querySelector('.crm-main');
                const currentMain = document.querySelector('.crm-main');
                const openInspectionModal = document.querySelector('.inspection-edit-modal');
                if (openInspectionModal) bootstrap.Modal.getInstance(openInspectionModal)?.hide();
                if (updatedMain && currentMain) currentMain.replaceWith(updatedMain);
                if (history.replaceState && cleanHref !== window.location.href) {
                    history.replaceState(null, '', cleanHref);
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (error) {
                let notice = form.querySelector('[data-inspection-error]');
                if (!notice) { notice = document.createElement('div'); notice.dataset.inspectionError = 'true'; notice.className = 'alert alert-danger crm-alert mt-3'; form.prepend(notice); }
                notice.textContent = error.message;
            } finally {
                if (submitButton) { submitButton.disabled = false; submitButton.innerHTML = originalLabel; }
            }
        });
    });

    document.addEventListener('click', async function (event) {
        const deleteBtn = event.target.closest('[data-delete-inspection-photo]');
        if (!deleteBtn) return;
        event.preventDefault();
        const url = deleteBtn.dataset.url;
        if (!url) return;
        if (!confirm('Delete this inspection photo? This cannot be undone.')) return;
        const wrapper = deleteBtn.closest('[data-inspection-photo]');
        const originalHTML = deleteBtn.innerHTML;
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        try {
            const response = await fetch(url, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' },
                body: JSON.stringify({ _token: csrfToken })
            });
            if (!response.ok) throw new Error('Failed to delete photo.');
            if (wrapper) wrapper.remove();
        } catch (error) {
            alert(error.message);
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = originalHTML;
        }
    });

    const paymentForm = document.querySelector('[data-rental-payment-form]');
    const paymentError = document.querySelector('[data-payment-error]');
    const rentalBalance = document.querySelector('[data-rental-balance]');

    paymentForm?.addEventListener('submit', async function (event) {
        event.preventDefault();
        paymentError?.classList.add('d-none');
        const submitButton = paymentForm.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        try {
            const response = await fetch(paymentForm.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(paymentForm) });
            const data = await response.json();
            if (!response.ok) throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Unable to record payment.');
            window.location.reload();
        } catch (error) {
            if (paymentError) { paymentError.textContent = error.message; paymentError.classList.remove('d-none'); }
        } finally {
            submitButton.disabled = false;
        }
    });

    const rows = document.querySelector('[data-rental-charge-rows]');
    const template = document.querySelector('[data-rental-charge-template]');
    const addButton = document.querySelector('[data-add-rental-charge]');
    const returnTime = document.getElementById('return_happened_at');
    const lateFeePreview = document.querySelector('[data-late-fee-preview]');
    const expectedReturn = new Date(@json($rental->expected_return_at?->toIso8601String()));
    const lateFeePerDay = Number(@json((float) $rental->late_fee_per_day));
    const currency = new Intl.NumberFormat('en-IN', { style: 'currency', currency: @json($crmSettings['currency'] ?: 'INR'), maximumFractionDigits: 2 });

    if (rows && template && addButton) {
        function syncChargeTypes() {
            const selects = Array.from(rows.querySelectorAll('select[name*="[charge_type]"]'));
            const selectedTypes = selects.map(function (select) { return select.value; }).filter(Boolean);
            selects.forEach(function (select) {
                Array.from(select.options).forEach(function (option) {
                    option.disabled = Boolean(option.value) && option.value !== select.value && selectedTypes.includes(option.value);
                });
            });
        }

        function updateAddState() {
            addButton.disabled = rows.querySelectorAll('.rental-charge-row').length >= 10;
            syncChargeTypes();
        }

        addButton.addEventListener('click', function () {
            if (rows.querySelectorAll('.rental-charge-row').length >= 10) return;
            const index = Number(rows.dataset.nextIndex || 1);
            const row = template.content.firstElementChild.cloneNode(true);
            row.querySelectorAll('[name]').forEach(function (field) {
                field.name = field.name.replace('__INDEX__', String(index));
            });
            rows.dataset.nextIndex = String(index + 1);
            rows.append(row);
            updateAddState();
        });

        rows.addEventListener('change', function (event) {
            if (event.target.matches('select[name*="[charge_type]"]')) syncChargeTypes();
        });

        rows.addEventListener('click', function (event) {
            const removeButton = event.target.closest('[data-remove-rental-charge]');
            if (!removeButton) return;
            const allRows = rows.querySelectorAll('.rental-charge-row');
            if (allRows.length === 1) {
                allRows[0].querySelectorAll('input').forEach(function (input) { input.value = ''; });
            } else {
                removeButton.closest('.rental-charge-row')?.remove();
            }
            updateAddState();
        });
        updateAddState();
    }

    function updateLateFeePreview() {
        if (!returnTime || !lateFeePreview) return;
        const actual = returnTime.value ? new Date(returnTime.value.replace(' ', 'T')) : null;
        if (!actual || Number.isNaN(actual.getTime()) || actual <= expectedReturn) {
            lateFeePreview.textContent = currency.format(0);
            return;
        }
        const lateDays = Math.ceil((actual - expectedReturn) / 86400000);
        lateFeePreview.textContent = currency.format(lateDays * lateFeePerDay) + ' (' + lateDays + ' days)';
    }

    returnTime?.addEventListener('input', updateLateFeePreview);
    returnTime?.addEventListener('change', updateLateFeePreview);
    updateLateFeePreview();
});
</script>
@endpush