<?php
/**
 * Admin Fees - Index Page
 *
 * Purpose: Manage fee structures including create, edit, and delete fee types
 * Route: admin.fees.index (GET)
 * Controller: App\Http\Controllers\Admin\FeeController@index
 *
 * Components:
 * - x-layouts::app: Main application layout
 * - Stats cards: Fee types count, revenue, pending, overdue
 * - Fee types table: List of all fee types with CRUD actions
 * - Create modal: Dialog form to create return new fee type
 * - Edit modals: Per-fee dialog forms to edit fee details
 * - Flux UI components: Buttons, forms
 *
 * Required Data Variables:
 * - $fees: Collection of Fee models
 *
 * Dependencies:
 * - Routes: admin.payments.index, admin.fees.store, admin.fees.update, admin.fees.destroy
 * - Models: Fee
 * - Helpers: __(), route(), number_format()
 */
