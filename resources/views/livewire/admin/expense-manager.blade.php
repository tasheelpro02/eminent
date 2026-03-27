<div>
    <!-- Styles Relocated and Refined -->
    <style>
        .expenses-wrapper {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .expense-card {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-radius: 40px;
            padding: 24px 30px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 15px 35px -12px rgba(0, 30, 60, 0.1);
            transition: 0.3s ease;
        }
        .expense-card:hover {
            background: rgba(255, 255, 255, 0.7);
            box-shadow: 0 20px 45px -15px rgba(0, 40, 90, 0.15);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        .page-header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #1a3a5f;
            letter-spacing: -0.5px;
        }
        .total-badge {
            background: white;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            color: #107c41;
            box-shadow: 0 8px 16px -8px rgba(0,0,0,0.1);
            border: 1px solid rgba(0,0,0,0.04);
            font-size: 1.1rem;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .input-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #4b6584;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: 4px;
        }
        input, select, textarea {
            background: rgba(255,255,255,0.9);
            border: 1px solid #d1d9e6;
            border-radius: 20px;
            padding: 12px 18px;
            font-size: 0.95rem;
            color: #1e3b5c;
            transition: all 0.2s;
            outline: none;
            width: 100%;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            background: white;
        }
        .btn-primary, .btn-secondary {
            border-radius: 40px;
            padding: 12px 28px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
        }
        .btn-primary { background: #1e6df2; color: white; }
        .btn-primary:hover { background: #1256c9; transform: translateY(-2px); }
        .btn-secondary { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .btn-secondary:hover { background: #e2e8f0; }

        .filter-bar-advanced {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: flex-end;
        }
        .filter-group {
            flex: 1;
            min-width: 140px;
        }
        .filter-group label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 4px;
            font-weight: 700;
        }
        .filter-actions {
            display: flex;
            gap: 10px;
            padding-bottom: 2px;
        }

        .expense-table-wrapper {
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
        }
        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #f8fafc; padding: 16px; text-align: left; font-size: 0.85rem; color: #64748b; border-bottom: 2px solid #f1f5f9; }
        td { padding: 16px; border-bottom: 1px solid #f1f5f9; color: #1e3b5c; font-size: 0.95rem; }
        .badge-payment { background: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: #475569; }
        .amount-cell { font-weight: 700; color: #059669; }

        /* Modal Styles matching App Theme */
        .modal {
            display: flex;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.2);
            backdrop-filter: blur(12px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }
        .modal-content {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(40px);
            border-radius: 40px;
            padding: 32px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            border: 1px solid rgba(255,255,255,0.4);
        }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .preview-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            backdrop-filter: blur(15px);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .preview-image {
            max-width: 100%;
            max-height: 100%;
            border-radius: 12px;
            box-shadow: 0 0 60px rgba(0,0,0,0.5);
        }
        .close-preview {
            position: absolute;
            top: 30px;
            right: 40px;
            color: white;
            font-size: 2.5rem;
            cursor: pointer;
            opacity: 0.7;
            transition: 0.2s;
        }
        .close-preview:hover { opacity: 1; transform: scale(1.1); }
    </style>

    <div class="expenses-wrapper" id="expense-top">
        <div class="page-header">
            <div>
                <h1><i class="fas fa-wallet"></i> Expenses</h1>
                <p style="margin: 0; color: #64748b; font-size: 0.9rem;">Management & Tracking</p>
            </div>
            <div style="display: flex; gap: 15px; align-items: center;">
                @if($search || $filterCategory !== 'ALL' || $filterPaymentMode !== 'ALL' || $filterDateFrom || $filterDateTo)
                    <div class="total-badge" style="background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2); color: #2563eb;">
                        <i class="fas fa-filter mr-1"></i> Filtered: AED {{ number_format($filteredTotal, 2) }}
                    </div>
                @endif
                <div class="total-badge" title="Expenses for {{ $currentMonth }}">
                    <i class="fas fa-calendar-check mr-1"></i> {{ $currentMonth }}: AED {{ number_format($monthlyTotal, 2) }}
                </div>
            </div>
        </div>

        <!-- ADD/EDIT EXPENSE CARD -->
        <div class="expense-card">
            <h3 style="margin-bottom: 1.5rem; font-weight: 600; color: #1e3b5e;"><i class="fas fa-{{ $editMode ? 'edit' : 'plus-circle' }} mr-2"></i> {{ $editMode ? 'Edit Record' : 'Log New Expense' }}</h3>
            <div class="form-grid">
                <div class="input-group">
                    <label><i class="fas fa-tag"></i> Amount (AED)</label>
                    <input type="number" wire:model="amount" placeholder="0.00" step="0.01">
                    @error('amount') <span style="color: #ef4444; font-size: 0.75rem; margin-top: 4px;">{{ $message }}</span> @enderror
                </div>
                <div class="input-group">
                    <label><i class="fas fa-layer-group"></i> Category</label>
                    <div style="display: flex; gap: 8px;">
                        <select wire:model="category_id">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <button type="button" onclick="document.getElementById('categoryModal').style.display = 'flex'" style="background: white; border: 1px solid #d1d9e6; width: 44px; height: 44px; border-radius: 15px; color: #3b82f6; cursor: pointer;"><i class="fas fa-plus"></i></button>
                    </div>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-credit-card"></i> Method</label>
                    <select wire:model="payment_mode">
                        @foreach(\App\Models\PaymentMode::where('is_active', true)->pluck('name') as $pm)
                            <option value="{{ $pm }}">{{ $pm }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label><i class="fas fa-calendar-alt"></i> Transaction Date</label>
                    <input type="date" wire:model="date">
                </div>
                <div class="input-group">
                    <label><i class="fas fa-paperclip"></i> Receipt (JPG limit 2MB)</label>
                    <input type="file" wire:model="attachment" accept="image/jpeg">
                    @if($existing_attachment && !$attachment)
                        <span style="font-size: 0.75rem; color: #3b82f6;">Existing file preserved</span>
                    @endif
                    @error('attachment') <span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span> @enderror
                </div>
                <div class="input-group" style="grid-column: span 2;">
                    <label><i class="fas fa-comment-dots"></i> Description / Remark</label>
                    <textarea rows="2" wire:model="remark" placeholder="Enter expense details..."></textarea>
                </div>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                @if($editMode)
                    <button class="btn-primary" wire:click="updateExpense" wire:loading.attr="disabled"><i class="fas fa-check"></i> Save Changes</button>
                    <button class="btn-secondary" wire:click="resetForm">Cancel</button>
                @else
                    <button class="btn-primary" wire:click="addExpense" wire:loading.attr="disabled"><i class="fas fa-save"></i> Log Expense</button>
                    <button class="btn-secondary" wire:click="resetForm">Reset Form</button>
                @endif
            </div>
        </div>

        <!-- FILTERS -->
        <div class="expense-card">
            <div class="filter-bar-advanced">
                <div class="filter-group">
                    <label>Quick Search</label>
                    <input type="text" wire:model.live="search" placeholder="Ref/Mode/Desc...">
                </div>
                <div class="filter-group">
                    <label>Category</label>
                    <select wire:model.live="filterCategory">
                        <option value="ALL">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label>Payment</label>
                    <select wire:model.live="filterPaymentMode">
                        <option value="ALL">All Methods</option>
                        @foreach(\App\Models\PaymentMode::where('is_active', true)->pluck('name') as $pm)
                            <option value="{{ $pm }}">{{ $pm }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label>From</label>
                    <input type="date" wire:model.live="filterDateFrom">
                </div>
                <div class="filter-group">
                    <label>To</label>
                    <input type="date" wire:model.live="filterDateTo">
                </div>
                <div class="filter-actions">
                    <button wire:click="clearFilters" class="btn-secondary" style="padding: 10px 16px;"><i class="fas fa-sync-alt"></i></button>
                    <button wire:click="exportExcel" class="btn-primary" style="background: #107c41; padding: 10px 20px;"><i class="fas fa-file-excel"></i></button>
                    <button wire:click="exportPDF" class="btn-primary" style="background: #e11d48; padding: 10px 20px;"><i class="fas fa-file-pdf"></i></button>
                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="expense-card" style="padding: 0;">
            <div class="expense-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Mode</th>
                            <th>Description</th>
                            <th>Receipt</th>
                            <th style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $exp)
                            <tr>
                                <td>{{ $exp->date->format('d/m/Y') }}</td>
                                <td><span class="badge-payment">{{ $exp->category->name }}</span></td>
                                <td class="amount-cell">AED {{ number_format($exp->amount, 2) }}</td>
                                <td>{{ $exp->payment_mode }}</td>
                                <td style="font-size: 0.85rem; opacity: 0.8;">{{ $exp->remark }}</td>
                                <td>
                                    @if($exp->attachment)
                                        <button wire:click="showPreview({{ $exp->id }})" style="border: 1px solid #d1d9e6; padding: 4px 10px; border-radius: 12px; font-size: 0.8rem; cursor: pointer; background: white; color: #1e6df2;"><i class="fas fa-eye"></i></button>
                                    @else
                                        <span style="color: #cbd5e1;">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <button wire:click="viewExpense({{ $exp->id }})" title="View Details" style="color: #64748b; background: none; border: none; cursor: pointer; font-size: 1.1rem;"><i class="fas fa-eye"></i></button>
                                        <button wire:click="editExpense({{ $exp->id }})" style="color: #3b82f6; background: none; border: none; cursor: pointer; font-size: 1.1rem;"><i class="fas fa-edit"></i></button>
                                        <button wire:click="deleteExpense({{ $exp->id }})" wire:confirm="Remove this expense?" style="color: #ef4444; background: none; border: none; cursor: pointer; font-size: 1.1rem;"><i class="fas fa-trash-alt"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8; font-style: italic;">No records found matching filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="padding: 16px 24px; text-align: right; color: #64748b; font-size: 0.8rem;">
                {{ count($expenses) }} records showing
            </div>
        </div>
    </div>

    <!-- Category Modal -->
    <div id="categoryModal" class="modal" style="display: none;">
        <div class="modal-content">
            <h3 style="margin-bottom: 20px; color: #1e3b5e;">New Category</h3>
            <div class="input-group">
                <input type="text" wire:model="newCategoryName" placeholder="e.g. Marketing, Travel">
                @error('newCategoryName') <span style="color: #ef4444; font-size: 0.75rem;">{{ $message }}</span> @enderror
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" wire:click="addCategory" class="btn-primary">Add</button>
                <button type="button" onclick="document.getElementById('categoryModal').style.display = 'none'" class="btn-secondary">Cancel</button>
            </div>
        </div>
    </div>

    <!-- View Expense Modal -->
    @if($viewingExpense)
        <div class="modal" style="display: flex;">
            <div class="modal-content" style="max-width: 500px; padding: 0; overflow: hidden; border-radius: 32px;">
                <div style="background: #1e3b5e; padding: 20px 30px; color: white; display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0; font-size: 1.2rem;">Expense Details</h3>
                    <i class="fas fa-times" wire:click="closeView" style="cursor: pointer; opacity: 0.8;"></i>
                </div>
                <div style="padding: 30px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                        <div>
                            <label style="display: block; font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 700; margin-bottom: 5px;">Date</label>
                            <div style="font-weight: 600; color: #1e3b5e;">{{ $viewingExpense->date->format('d M, Y') }}</div>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 700; margin-bottom: 5px;">Category</label>
                            <span class="badge-payment">{{ $viewingExpense->category->name }}</span>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 700; margin-bottom: 5px;">Amount</label>
                            <div style="font-size: 1.3rem; font-weight: 700; color: #059669;">AED {{ number_format($viewingExpense->amount, 2) }}</div>
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 700; margin-bottom: 5px;">Payment Method</label>
                            <div style="font-weight: 600; color: #1e3b5e;">{{ $viewingExpense->payment_mode }}</div>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 700; margin-bottom: 5px;">Description / Remark</label>
                        <div style="background: #f8fafc; padding: 15px; border-radius: 16px; color: #475569; font-size: 0.95rem; border: 1px solid #eef2f6;">
                            {{ $viewingExpense->remark ?: 'No remark provided.' }}
                        </div>
                    </div>

                    @if($viewingExpense->attachment)
                        <div>
                            <label style="display: block; font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 700; margin-bottom: 10px;">Receipt Attachment</label>
                            <div style="border-radius: 16px; overflow: hidden; border: 1px solid #eef2f6; cursor: pointer;" wire:click="$set('previewImage', '{{ $viewingExpense->attachment }}')">
                                <img src="{{ $viewingExpense->attachment }}" style="width: 100%; display: block; max-height: 200px; object-fit: cover;">
                                <div style="padding: 10px; background: #f8fafc; text-align: center; color: #3b82f6; font-size: 0.8rem; font-weight: 600;">
                                    <i class="fas fa-search-plus mr-1"></i> Click to enlarge
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div style="padding: 20px 30px; background: #f8fafc; text-align: right; border-top: 1px solid #eef2f6;">
                    <button class="btn-secondary" wire:click="closeView" style="padding: 8px 24px;">Close</button>
                    <button class="btn-primary" wire:click="editExpense({{ $viewingExpense->id }})" style="padding: 8px 24px;">Edit</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Preview Modal -->
    @if($previewImage)
        <div class="preview-overlay">
            <i class="fas fa-times close-preview" wire:click="$set('previewImage', null)"></i>
            <img src="{{ $previewImage }}" class="preview-image">
        </div>
    @endif

    <script>
        window.addEventListener('close-modal', () => document.getElementById('categoryModal').style.display = 'none');
        window.addEventListener('scroll-to-top', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    </script>
</div>
