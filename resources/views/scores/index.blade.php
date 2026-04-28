<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生成绩</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        h1 {
            color: #333;
            margin: 0;
        }
        .add-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        .add-btn:hover {
            background: #5a67d8;
        }
        .search-box {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 16px;
        }
        .error-message {
            background: #fee;
            color: #c33;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #fcc;
            display: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #667eea;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .score {
            font-weight: bold;
            color: #667eea;
        }
        .action-btn {
            padding: 5px 10px;
            margin-right: 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        .edit-btn {
            background: #48bb78;
            color: white;
        }
        .delete-btn {
            background: #f56565;
            color: white;
        }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            gap: 10px;
        }
        .pagination a {
            padding: 8px 12px;
            text-decoration: none;
            border: 1px solid #ddd;
            border-radius: 3px;
            color: #667eea;
        }
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        .pagination .disabled {
            color: #ccc;
            pointer-events: none;
        }
        .pagination .current {
            background: #667eea;
            color: white;
            border: 1px solid #667eea;
        }
        /* Modal 样式 */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 20px;
            width: 400px;
            border-radius: 10px;
            position: relative;
        }
        .modal-close {
            position: absolute;
            right: 10px;
            top: 10px;
            font-size: 24px;
            cursor: pointer;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 16px;
        }
        .modal-buttons {
            text-align: right;
            margin-top: 20px;
        }
        .modal-btn {
            padding: 8px 16px;
            margin-left: 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .modal-btn-primary {
            background: #667eea;
            color: white;
        }
        .modal-btn-secondary {
            background: #e2e8f0;
            color: #333;
        }
        .modal-btn-primary:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 cljiang's 学生成绩表</h1>
            <button class="add-btn" onclick="openAddModal()">添加</button>
        </div>

        <!-- 错误提示区域 -->
        <div id="errorMessage" class="error-message"></div>

        <!-- 搜索框 -->
        <form method="GET" action="/scores">
            <input type="text"
                   name="keyword"
                   class="search-box"
                   placeholder="输入姓名搜索..."
                   value="{{ $keyword or '' }}">
        </form>

        <!-- JavaScript 变量 -->
        <script>
            const currentKeyword = "{{ $keyword or '' }}";
        </script>
        </form>

        <!-- 成绩表格 -->
        <table>
            <thead>
                <tr>
                    <th>姓名</th>
                    <th>成绩</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse($scores as $score)
                    <tr>
                        <td>{{ $score->name }}</td>
                        <td class="score">{{ $score->score }}</td>
                        <td>
                            <button class="action-btn edit-btn" onclick="openEditModal('{{ $score->id }}', '{{ $score->name }}', '{{ $score->score }}')">编辑</button>
                            <button class="action-btn delete-btn" onclick="openDeleteModal('{{ $score->id }}', '{{ $score->name }}')">删除</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #999;">
                            暂无数据
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- 分页 -->
        @if($scores->hasPages())
        <div class="pagination">
            <!-- 上一页 -->
            <a href="{{ $scores->onFirstPage() ? '#' : $scores->previousPageUrl() }}"
               class="{{ $scores->onFirstPage() ? 'disabled' : '' }}">
                上一页
            </a>

            <!-- 页码 -->
            @php
                $start = max(1, $scores->currentPage() - 2);
                $end = min($scores->lastPage(), $scores->currentPage() + 2);

                if ($start > 1) {
                    echo '<a href="' . $scores->url(1) . '">1</a>';
                    if ($start > 2) {
                        echo '<span>...</span>';
                    }
                }

                for ($i = $start; $i <= $end; $i++) {
                    echo '<a href="' . $scores->url($i) . '" class="' . ($i == $scores->currentPage() ? 'current' : '') . '">' . $i . '</a>';
                }

                if ($end < $scores->lastPage()) {
                    if ($end < $scores->lastPage() - 1) {
                        echo '<span>...</span>';
                    }
                    echo '<a href="' . $scores->url($scores->lastPage()) . '">' . $scores->lastPage() . '</a>';
                }
            @endphp

            <!-- 下一页 -->
            <a href="{{ $scores->hasMorePages() ? $scores->nextPageUrl() : '#' }}"
               class="{{ !$scores->hasMorePages() ? 'disabled' : '' }}">
                下一页
            </a>
        </div>
        @endif
    </div>

    <!-- 添加 Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeAddModal()">&times;</span>
            <h2>添加学生成绩</h2>
            <form id="addForm" method="POST" action="/scores">
                @method('POST')
                @csrf
                <div class="form-group">
                    <label for="addName">姓名：</label>
                    <input type="text" id="addName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="addScore">成绩：</label>
                    <input type="number" id="addScore" name="score" min="0" max="100" required>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="modal-btn modal-btn-secondary" onclick="closeAddModal()">取消</button>
                    <button type="submit" class="modal-btn modal-btn-primary" id="addSubmitBtn" disabled>确定</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 编辑 Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeEditModal()">&times;</span>
            <h2>编辑学生成绩</h2>
            <form method="POST" action="/scores/" id="editForm">
                @method('PUT')
                @csrf
                <input type="hidden" id="editId" name="id" value="">
                <div class="form-group">
                    <label for="editName">姓名：</label>
                    <input type="text" id="editName" name="name" value="" readonly>
                </div>
                <div class="form-group">
                    <label for="editScore">成绩：</label>
                    <input type="number" id="editScore" name="score" min="0" max="100" required value="">
                </div>
                <div class="modal-buttons">
                    <button type="button" class="modal-btn modal-btn-secondary" onclick="closeEditModal()">取消</button>
                    <button type="submit" class="modal-btn modal-btn-primary">确定</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 删除确认 Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeDeleteModal()">&times;</span>
            <h2>删除确认</h2>
            <p>确定要删除 <span id="deleteName"></span> 的成绩吗？</p>
            <form method="POST" action="/scores/" id="deleteForm">
                @method('DELETE')
                @csrf
                <input type="hidden" id="deleteId" name="id" value="">
                <div class="modal-buttons">
                    <button type="button" class="modal-btn modal-btn-secondary" onclick="closeDeleteModal()">取消</button>
                    <button type="submit" class="modal-btn modal-btn-primary">确定删除</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 显示错误信息
        function showError(message) {
            const errorDiv = document.getElementById('errorMessage');
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
            setTimeout(() => {
                errorDiv.style.display = 'none';
            }, 5000);
        }

        // 显示成功信息
        function showSuccess(message) {
            const errorDiv = document.getElementById('errorMessage');
            errorDiv.style.background = '#d4edda';
            errorDiv.style.color = '#155724';
            errorDiv.style.borderColor = '#c3e6cb';
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
            setTimeout(() => {
                errorDiv.style.display = 'none';
            }, 3000);
        }

        // 添加 Modal
        function openAddModal() {
            document.getElementById('addModal').style.display = 'block';
            document.getElementById('addName').focus();
            document.getElementById('addName').value = '';
            document.getElementById('addScore').value = '';
            updateAddSubmitButton();
        }

        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        // 编辑 Modal
        function openEditModal(id, name, score) {
            document.getElementById('editModal').style.display = 'block';
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editScore').value = score;
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // 删除 Modal
        function openDeleteModal(id, name) {
            document.getElementById('deleteModal').style.display = 'block';
            document.getElementById('deleteId').value = id;
            document.getElementById('deleteName').textContent = name;
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // 更新添加按钮状态
        function updateAddSubmitButton() {
            const name = document.getElementById('addName').value;
            const score = document.getElementById('addScore').value;
            const submitBtn = document.getElementById('addSubmitBtn');

            submitBtn.disabled = !name || !score;
        }

        // 监听输入变化
        document.getElementById('addName').addEventListener('input', updateAddSubmitButton);
        document.getElementById('addScore').addEventListener('input', updateAddSubmitButton);

        // 处理表单提交 - 使用 AJAX
        document.getElementById('addForm').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Add form submitted');
            const formData = new FormData(this);

            // 添加CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }

            fetch('/scores', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    showSuccess(data.message);
                    closeAddModal();
                    window.location.reload();
                } else {
                    showError(data.message || '添加失败');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('网络错误，请重试');
            });
        });

        // 处理编辑表单提交
        document.querySelector('#editModal form').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Edit form submitted');

            // 获取表单数据
            const name = document.getElementById('editName').value;
            const score = document.getElementById('editScore').value;
            const id = document.getElementById('editId').value;
            console.log('Edit ID:', id, 'Name:', name, 'Score:', score);

            // 创建新的FormData对象
            const formData = new FormData();
            formData.append('name', name);
            formData.append('score', score);

            // 添加CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }

            // 设置表单的action属性
            this.action = '/scores/' + id;

            fetch(this.action, {
                method: 'PUT',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    showSuccess(data.message);
                    closeEditModal();
                    window.location.reload();
                } else {
                    showError(data.message || '编辑失败');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('网络错误，请重试');
            });
        });

        // 处理删除表单提交
        document.querySelector('#deleteModal form').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Delete form submitted');
            const formData = new FormData(this);
            const id = document.getElementById('deleteId').value;
            console.log('Delete ID:', id);

            // 添加CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }

            fetch(this.action + id, {
                method: 'DELETE',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    showSuccess(data.message);
                    closeDeleteModal();
                    window.location.reload();
                } else {
                    showError(data.message || '删除失败');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('网络错误，请重试');
            });
        });

        // 点击模态框外部关闭
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
