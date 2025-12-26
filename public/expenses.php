<?php

require_once __DIR__ . '/../vendor/autoload.php';
use Ycode\SmartWallet\Core\Connection;
use Ycode\SmartWallet\Model\Expense;
use Ycode\SmartWallet\Model\Category;
use Ycode\SmartWallet\services\ExpenseController;
use Ycode\SmartWallet\Repositories\CategoryRepository;

$sessionLifetime = 60 * 60 * 24;

ini_set('session.gc_maxlifetime', $sessionLifetime);

session_set_cookie_params([
    'lifetime' => $sessionLifetime,
    'path'     => '/',
    'domain'   => '',
    'secure'   => false,   
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (time() - $_SESSION['login_time'] > $sessionLifetime) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['action'])) {
        if($_POST['action'] === 'add') {
            $expenseDTO = new Expense(
                $user_id,
                (float) $_POST['amount'],
                (int) $_POST['category_id'],
                null, 
                $_POST['description'],
                null,
                null, 
                $_POST['expense_date'] ,
                null 
            );

            $expenseAction = new ExpenseController();
            $expenseAction->addExpense($expenseDTO);
        }
        elseif($_POST['action'] === 'edit') {
            $expenseDTO = new Expense(
                $user_id,
                (float) $_POST['new-amount'],
                (int) $_POST['new-category_id'],
                null, 
                $_POST['new-description'],
                (int) $_POST['id'],
                null, 
                $_POST['new-date'],
                null 
            );

            $expenseAction = new ExpenseController();
            $expenseAction->modifyExpense($expenseDTO);
        }
        elseif($_POST['action'] === 'delete') {
            $expenseAction = new ExpenseController();
            $expenseAction->deleteExpense($_POST['delete-id'], $user_id);
        }
    } else {
        header("Location: expenses.php");
        exit();
    }
}

$db = Connection::getConnection();

$categoryRepo = new CategoryRepository();
$categories = $categoryRepo->allCategories() ?? []; 

$current_month = date('Y-m');
$monthly_expenses = 0;
$this_month_count = 0;

$monthly_sql = $db->prepare("
    SELECT SUM(amount) as total, COUNT(*) as count 
    FROM expenses 
    WHERE user_id = ? AND DATE_FORMAT(created_at, '%Y-%m') = ?
");
$monthly_sql->execute([$user_id, $current_month]);
$monthly_data = $monthly_sql->fetch(PDO::FETCH_ASSOC);
if ($monthly_data) {
    $monthly_expenses = $monthly_data['total'] ?? 0;
    $this_month_count = $monthly_data['count'] ?? 0;
}

$avg_expense = $this_month_count > 0 ? $monthly_expenses / $this_month_count : 0;

$total_sql = $db->prepare("SELECT COUNT(*) as total FROM expenses WHERE user_id = ?");
$total_sql->execute([$user_id]);
$total_data = $total_sql->fetch(PDO::FETCH_ASSOC);
$total_expenses = $total_data['total'] ?? 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenses - Smart Wallet</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .expense-gradient { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease forwards;
        }
        
        .category-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }
    </style>
    <script>
    
    function openAddExpenseModal() {
        const modal = document.getElementById('add-expense-modal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeAddExpenseModal() {
        const modal = document.getElementById('add-expense-modal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }
    
    function openEditExpenseModal() {
        const modal = document.getElementById('edit-expense-modal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeEditExpenseModal() {
        const modal = document.getElementById('edit-expense-modal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }
    
    function openDeleteExpenseModal() {
        const modal = document.getElementById('delete-expense-modal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }
    
    function closeDeleteExpenseModal() {
        const modal = document.getElementById('delete-expense-modal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }
    
    function editExpense(button) {
        const expenseDiv = button.closest('div[data-id]');
        if (!expenseDiv) return;
        
        document.getElementById('edit-expense-id').value = expenseDiv.dataset.id;
        document.getElementById('edit-expense-description').value = expenseDiv.dataset.description;
        document.getElementById('edit-expense-amount').value = expenseDiv.dataset.amount;
        document.getElementById('edit-expense-category').value = expenseDiv.dataset.categoryId;
        document.getElementById('edit-expense-date').value = expenseDiv.dataset.date;
        
        openEditExpenseModal();
    }
    
    function deleteExpense(button) {
        const expenseDiv = button.closest('div[data-id]');
        if (!expenseDiv) return;
        
        const id = expenseDiv.dataset.id;
        const description = expenseDiv.dataset.description;
        const amount = expenseDiv.dataset.amount;
        
        document.getElementById('delete-expense-id').value = id;
        document.getElementById('delete-expense-details').textContent = 
            `${description} - ${parseFloat(amount).toFixed(2)} DH`;
        
        openDeleteExpenseModal();
    }
    
    function filterExpenses() {
        const categoryFilter = document.getElementById('filter-category').value;
        const expenseElements = document.querySelectorAll('#expenses-list > div[data-id]');
        
        expenseElements.forEach(element => {
            const categoryId = element.dataset.categoryId;
            element.style.display = (categoryFilter && categoryId !== categoryFilter) ? 'none' : '';
        });
    }
    </script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center">
                <a href="home.php" class="flex items-center">
                    <i class="fas fa-wallet text-blue-600 text-2xl mr-2"></i>
                    <h1 class="text-2xl font-bold text-gray-900">Smart<span class="text-blue-600">Wallet</span></h1>
                </a>
            </div>
            <div class="space-x-4">
                <a href="dashboard.php" class="text-gray-700 hover:text-blue-600 font-medium px-3 py-2 rounded transition-colors">Dashboard</a>
                <a href="incomes.php" class="text-gray-700 hover:text-blue-600 font-medium px-3 py-2 rounded transition-colors">Incomes</a>
                <a href="expenses.php" class="bg-blue-600 text-white font-medium px-4 py-2 rounded transition-colors">Expenses</a>
                <a href="logout.php" class="text-gray-700 hover:text-blue-600 font-medium px-3 py-2 rounded transition-colors">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Expense Management</h1>
                <p class="text-gray-600 mt-2">Track and control your spending</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="bg-white rounded-xl shadow p-4">
                    <p class="text-sm text-gray-500">Monthly Expenses</p>
                    <p class="text-2xl font-bold text-red-600"><?php echo number_format($monthly_expenses, 2); ?> DH</p>
                </div>
                <button onclick="openAddExpenseModal()" 
                        class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-lg flex items-center transition-colors">
                    <i class="fas fa-plus mr-2"></i> Add Expense
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-500 text-sm">Total Expenses</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $total_expenses; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="text-sm text-gray-500">All time</div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-500 text-sm">This Month</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $this_month_count; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="text-sm text-gray-500">Expense transactions</div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-500 text-sm">Avg. per Expense</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo number_format($avg_expense, 2); ?> DH</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-chart-line text-yellow-600 text-xl"></i>
                    </div>
                </div>
                <div class="text-sm text-gray-500">Monthly average</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-800">All Expenses</h2>
                <div class="flex items-center space-x-2">
                    <select id="filter-category" onchange="filterExpenses()" 
                            class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category->getId()); ?>">
                            <?php echo htmlspecialchars($category->getName()); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div id="expenses-list" class="divide-y divide-gray-200">
                <?php
                $expenseAction = new ExpenseController();
                $expenses = $expenseAction->allExpenses($user_id);
                
                if ($expenses !== null && count($expenses) > 0) {
                    $categoryMap = [];
                    foreach ($categories as $category) {
                        $categoryMap[$category->getId()] = $category->getName();
                    }
                    
                    foreach ($expenses as $expense) {
                        $date = new DateTime($expense->getCreatedAt());
                        $formattedDate = $date->format('M d, Y');
                        $categoryName = $categoryMap[$expense->getCategoryId()] ?? 'Uncategorized';
                        ?>
                        <div class="p-6 hover:bg-gray-50 transition-colors fade-in" 
                             data-id="<?php echo $expense->getExpenseId(); ?>"
                             data-amount="<?php echo $expense->getAmount(); ?>"
                             data-description="<?php echo htmlspecialchars($expense->getDescription()); ?>"
                             data-category-id="<?php echo $expense->getCategoryId(); ?>"
                             data-date="<?php echo $expense->getCreatedAt(); ?>">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                        <i class="fas fa-arrow-up text-red-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center mb-1">
                                            <h3 class="font-bold text-gray-900 text-lg mr-3"><?php echo htmlspecialchars($expense->getDescription()); ?></h3>
                                            <span class="px-2 py-1 rounded-full text-xs font-medium" 
                                                  style="background-color: #8B5CF620; color: #8B5CF6;">
                                                <?php echo htmlspecialchars($categoryName); ?>
                                            </span>
                                        </div>
                                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                                            <span class="flex items-center">
                                                <i class="fas fa-calendar-alt mr-1"></i>
                                                <?php echo $formattedDate; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-6">
                                    <div class="text-right">
                                        <div class="text-2xl font-bold text-red-600">
                                            -<?php echo number_format($expense->getAmount(), 2); ?> DH
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button onclick="editExpense(this)" 
                                                class="text-blue-600 hover:text-blue-800 font-medium flex items-center"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="deleteExpense(this)" 
                                                class="text-red-600 hover:text-red-800 font-medium flex items-center"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-shopping-bag text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">No Expenses Yet</h3>
                        <p class="text-gray-600 mb-6">Add your first expense to start tracking</p>
                        <button onclick="openAddExpenseModal()" 
                                class="bg-red-600 hover:bg-red-700 text-white font-bold px-8 py-3 rounded-lg inline-flex items-center transition-colors">
                            <i class="fas fa-plus mr-2"></i> Add Your First Expense
                        </button>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </div>

    <div id="add-expense-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Add New Expense</h3>
                <button onclick="closeAddExpenseModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="expenses.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="add">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Description *</label>
                    <input type="text" name="description" required class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Amount (DH) *</label>
                    <input type="number" step="0.01" name="amount" required class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Category *</label>
                    <select name="category_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category->getId()); ?>"><?php echo htmlspecialchars($category->getName()); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Date</label>
                    <input type="date" name="expense_date" class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-red-500" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeAddExpenseModal()" class="flex-1 bg-gray-200 py-3 rounded-lg">Cancel</button>
                    <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-lg">Add Expense</button>
                </div>
            </form>
        </div>
    </div>

    <div id="edit-expense-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Edit Expense</h3>
                <button onclick="closeEditExpenseModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="expenses.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit-expense-id">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Description *</label>
                    <input type="text" name="new-description" id="edit-expense-description" required class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Amount (DH) *</label>
                    <input type="number" step="0.01" name="new-amount" id="edit-expense-amount" required class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Category *</label>
                    <select name="new-category_id" id="edit-expense-category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-red-500">
                        <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category->getId()); ?>"><?php echo htmlspecialchars($category->getName()); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Date</label>
                    <input type="date" name="new-date" id="edit-expense-date" class="w-full px-4 py-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-red-500">
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeEditExpenseModal()" class="flex-1 bg-gray-200 py-3 rounded-lg">Cancel</button>
                    <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-lg">Update Expense</button>
                </div>
            </form>
        </div>
    </div>

    <div id="delete-expense-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Delete Expense</h3>
                <p class="text-gray-600">Are you sure you want to delete this expense?</p>
                <p class="text-sm text-gray-500 mt-2" id="delete-expense-details"></p>
            </div>
            <form action="expenses.php" method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="delete-id" id="delete-expense-id">
                <div class="flex gap-3">
                    <button type="button" onclick="closeDeleteExpenseModal()" class="flex-1 bg-gray-200 py-3 rounded-lg">Cancel</button>
                    <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-lg">Delete Expense</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const modals = document.querySelectorAll('[id$="-modal"]');
        modals.forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    if (this.id === 'add-expense-modal') closeAddExpenseModal();
                    else if (this.id === 'edit-expense-modal') closeEditExpenseModal();
                    else if (this.id === 'delete-expense-modal') closeDeleteExpenseModal();
                }
            });
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddExpenseModal(); closeEditExpenseModal(); closeDeleteExpenseModal();
            }
        });
    });
    </script>
</body>
</html>