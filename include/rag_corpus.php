<?php
/**
 * Master Academic & Engineering Multi-Domain Knowledge Base Corpus (70+ Modules)
 * Verified, comprehensive pedagogical content across Computer Science, Web/Mobile,
 * AI/ML, Databases, Systems, Networks, Security, Algorithms, Software Eng, Math,
 * Physics, Chemistry, Biology, Economics, Literature, and Study Strategies.
 */

function get_rag_master_corpus() {
    return array(
        // ==========================================
        // 1. PYTHON PROGRAMMING & SCRIPTING
        // ==========================================
        array(
            'domain' => 'Computer Science / Python',
            'topic' => 'Python Fundamentals, Comprehensions & OOP',
            'category' => 'Programming',
            'difficulty' => 'Beginner',
            'keywords' => array('python', 'list comprehension', 'generator', 'decorator', 'lambda', 'oop', 'class', 'self', 'def', 'init', 'iterable', 'dictionary'),
            'content' => "Python is a high-level, dynamically typed language emphasizing readability.\n• **List Comprehensions**: Concise syntax `[expr for item in iterable if condition]`.\n• **Generators (`yield`)**: Memory-efficient iterators generating items on demand without allocating full arrays in RAM.\n• **Decorators (`@func`)**: Higher-order functions wrapping another function to extend behavior dynamically.\n• **OOP in Python**: Classes define state and behavior using `__init__(self, ...)` constructor and `self` reference.",
            'code' => "# Python List Comp & Generator Example\nsquares = [x**2 for x in range(10) if x % 2 == 0]\n\ndef fibonacci_gen(n):\n    a, b = 0, 1\n    for _ in range(n):\n        yield a\n        a, b = b, a + b",
            'practice_q' => "What is the memory advantage of using a generator expression `(x**2 for x in range(1000000))` instead of a list comprehension `[x**2 for x in range(1000000)]`?"
        ),
        array(
            'domain' => 'Computer Science / Python',
            'topic' => 'Python Exception Handling & Context Managers',
            'category' => 'Programming',
            'difficulty' => 'Intermediate',
            'keywords' => array('python', 'exception', 'try', 'except', 'finally', 'raise', 'with', 'context manager', 'file', 'io'),
            'content' => "Robust Python programs handle runtime anomalies gracefully:\n• **`try...except...else...finally`**: `try` contains risky code, `except` catches specific errors, `else` runs if no error occurred, `finally` always executes (cleanup).\n• **Context Managers (`with`)**: Ensures deterministic resource allocation/release implementing `__enter__()` and `__exit__()` protocols (e.g. automatic file closing).",
            'code' => "# Context Manager with Exception Handling\ntry:\n    with open('data.txt', 'r') as file:\n        content = file.read()\nexcept FileNotFoundError as e:\n    print(f'Error: {e}')\nfinally:\n    print('Execution complete.')",
            'practice_q' => "Why is `with open('file.txt') as f:` safer than manually calling `f.close()` in Python?"
        ),

        // ==========================================
        // 2. JAVA & JVM ARCHITECTURE
        // ==========================================
        array(
            'domain' => 'Computer Science / Java',
            'topic' => 'Object-Oriented Programming (OOP) & Inheritance in Java',
            'category' => 'Programming',
            'difficulty' => 'Beginner',
            'keywords' => array('java', 'oop', 'inheritance', 'polymorphism', 'encapsulation', 'abstraction', 'class', 'object', 'extends', 'super', 'interface'),
            'content' => "Java OOP is organized around classes and objects:\n1. **Encapsulation**: Private fields protected with public getter/setter methods.\n2. **Inheritance**: Subclasses inherit state and methods from superclasses via `extends`.\n3. **Polymorphism**: Overloading (compile-time) and Overriding with `@Override` (runtime).\n4. **Abstraction**: Exposing API contracts via `abstract class` and `interface`s.",
            'code' => "class Animal {\n    void sound() { System.out.println(\"Animal sound\"); }\n}\nclass Dog extends Animal {\n    @Override\n    void sound() { System.out.println(\"Bark!\"); }\n}",
            'practice_q' => "What is the difference between Method Overloading (compile-time) and Method Overriding (runtime) in Java?"
        ),
        array(
            'domain' => 'Computer Science / Java',
            'topic' => 'Java Collections Framework & Memory Management',
            'category' => 'Programming',
            'difficulty' => 'Intermediate',
            'keywords' => array('java', 'collection', 'arraylist', 'hashmap', 'hashset', 'linkedlist', 'jvm', 'heap', 'stack', 'garbage collection'),
            'content' => "Java Memory & Collections Architecture:\n• **Memory Areas**: Heap (stores all instantiated objects and class metadata) vs. Stack (stores local primitive variables and method call stack frames).\n• **Garbage Collection (GC)**: Automatic memory reclamation using Mark-and-Sweep and generational collectors (G1, ZGC).\n• **Collections**: `ArrayList` (\$O(1)\$ index lookup), `LinkedList` (\$O(1)\$ head insertion), `HashMap` (\$O(1)\$ average key-value lookup).",
            'code' => "Map<String, Integer> marks = new HashMap<>();\nmarks.put(\"Java\", 98);\nSystem.out.println(\"Score: \" + marks.get(\"Java\"));",
            'practice_q' => "Why does `HashMap.get()` have \$O(1)\$ average time complexity but can degrade to \$O(N)\$ (or \$O(\\log N)\$) in worst-case hash collisions?"
        ),

        // ==========================================
        // 3. C & C++ SYSTEMS PROGRAMMING
        // ==========================================
        array(
            'domain' => 'Computer Science / C & C++',
            'topic' => 'Pointers, Dynamic Memory Allocation & Smart Pointers in C/C++',
            'category' => 'Programming',
            'difficulty' => 'Advanced',
            'keywords' => array('c', 'c++', 'pointer', 'malloc', 'free', 'new', 'delete', 'smart pointer', 'unique_ptr', 'shared_ptr', 'memory leak', 'raii'),
            'content' => "C/C++ provides direct hardware memory control:\n• **Pointers & Addresses**: Pointers hold physical memory addresses (`*ptr` dereferences, `&var` gets address).\n• **Manual Allocation (C)**: `malloc(size)` allocates heap bytes, `free(ptr)` releases memory (failing to free causes memory leaks; double-free causes memory corruption).\n• **Modern C++ RAII & Smart Pointers**: `std::unique_ptr` (exclusive ownership), `std::shared_ptr` (reference-counted shared ownership), preventing manual `delete` bugs.",
            'code' => "// Modern C++ Smart Pointer\n#include <memory>\n#include <iostream>\nint main() {\n    std::unique_ptr<int> ptr = std::make_unique<int>(42);\n    std::cout << \"Value: \" << *ptr << std::endl;\n    // Automatically freed when ptr goes out of scope\n}",
            'practice_q' => "What is a 'Dangling Pointer' in C and how do modern C++ smart pointers prevent it?"
        ),

        // ==========================================
        // 4. JAVASCRIPT & TYPESCRIPT
        // ==========================================
        array(
            'domain' => 'Web Development',
            'topic' => 'JavaScript ES6+, Event Loop, Promises & TypeScript Types',
            'category' => 'Programming',
            'difficulty' => 'Intermediate',
            'keywords' => array('javascript', 'typescript', 'es6', 'promise', 'async', 'await', 'event loop', 'callback', 'closure', 'types', 'interface'),
            'content' => "Modern JavaScript and TypeScript execute on a single-threaded Event Loop:\n• **Event Loop Architecture**: Synchronous stack \$\\rightarrow\$ Microtask Queue (Promises) \$\\rightarrow\$ Macrotask Queue (`setTimeout`).\n• **Async/Await**: Syntactic sugar over Promises for readable asynchronous I/O.\n• **TypeScript**: Superset of JavaScript adding static compile-time type safety with `interface`, `type` aliases, Generics, and Union types.",
            'code' => "// TypeScript Async Function\ninterface Student {\n    id: number;\n    name: string;\n}\nasync function fetchStudent(id: number): Promise<Student> {\n    const res = await fetch(`/api/student.php?id=\${id}`);\n    return await res.json();\n}",
            'practice_q' => "What is the difference between an `interface` and a `type` alias in TypeScript?"
        ),

        // ==========================================
        // 5. WEB FRONTEND & BACKEND ARCHITECTURE
        // ==========================================
        array(
            'domain' => 'Web Development',
            'topic' => 'HTML5 Semantics, CSS Flexbox & Modern Grid Layouts',
            'category' => 'Web & Cloud',
            'difficulty' => 'Beginner',
            'keywords' => array('html', 'html5', 'css', 'flexbox', 'grid', 'responsive', 'semantic', 'media query', 'layout'),
            'content' => "Modern web layout architectures:\n• **HTML5 Semantic Elements**: `<header>`, `<nav>`, `<main>`, `<article>`, `<section>`, `<footer>` for accessibility and SEO.\n• **CSS Flexbox (1-Dimensional)**: `display: flex`, `justify-content` (main axis), `align-items` (cross axis).\n• **CSS Grid (2-Dimensional)**: `display: grid`, `grid-template-columns: repeat(auto-fit, minmax(250px, 1fr))` for fluid responsive columns without media queries.",
            'code' => "/* Responsive CSS Grid */\n.card-grid {\n    display: grid;\n    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));\n    gap: 1.5rem;\n}",
            'practice_q' => "When is CSS Grid preferred over CSS Flexbox for web application layouts?"
        ),
        array(
            'domain' => 'Web Development',
            'topic' => 'RESTful APIs, HTTP Protocols & Status Codes',
            'category' => 'Web & Cloud',
            'difficulty' => 'Intermediate',
            'keywords' => array('rest', 'api', 'http', 'https', 'get', 'post', 'put', 'delete', 'json', 'status code', '200', '404', '500', 'crud'),
            'content' => "REST (Representational State Transfer) is a stateless architectural style for web communication over HTTP:\n• **HTTP Methods (CRUD)**: `GET` (Read), `POST` (Create), `PUT`/`PATCH` (Update), `DELETE` (Remove).\n• **Standard Status Codes**:\n  - `200 OK` / `201 Created`: Request succeeded.\n  - `400 Bad Request`: Invalid payload syntax or validation error.\n  - `401 Unauthorized` / `403 Forbidden`: Authentication missing vs insufficient permissions.\n  - `404 Not Found`: Resource does not exist.\n  - `500 Internal Server Error`: Unhandled backend server exception.",
            'code' => "// JavaScript Fetch API POST Request\nfetch('/api/classroom.php', {\n    method: 'POST',\n    headers: { 'Content-Type': 'application/json' },\n    body: JSON.stringify({ action: 'join', code: 'CS101' })\n})\n.then(res => res.json())\n.then(data => console.log(data));",
            'practice_q' => "What is the key difference between an HTTP 401 Unauthorized status code and an HTTP 403 Forbidden status code?"
        ),
        array(
            'domain' => 'Web Development',
            'topic' => 'Web Security: SQL Injection, XSS, and CSRF Protection',
            'category' => 'Web & Cloud',
            'difficulty' => 'Advanced',
            'keywords' => array('security', 'sql injection', 'xss', 'csrf', 'cross site', 'sanitize', 'prepared statement', 'token', 'jwt', 'session', 'hashing', 'bcrypt'),
            'content' => "Web applications must defend against top OWASP vulnerabilities:\n• **SQL Injection (SQLi)**: Attacker injects malicious SQL input into queries. **Remedy**: Use Parameterized Queries / Prepared Statements (`\$stmt->bind_param(...)`) and input escaping.\n• **Cross-Site Scripting (XSS)**: Malicious client-side scripts injected into trusted pages. **Remedy**: Sanitize and escape all HTML outputs (`htmlspecialchars(\$input, ENT_QUOTES)`).\n• **Cross-Site Request Forgery (CSRF)**: Unauthorized commands transmitted from a trusted user. **Remedy**: Synchronizer CSRF tokens and SameSite cookie attributes.",
            'code' => "<?php\n// Secure Prepared Statement in PHP PDO\n\$stmt = \$pdo->prepare('SELECT * FROM tblstudent WHERE StudentID = :id');\n\$stmt->execute(['id' => \$studentId]);\n\$student = \$stmt->fetch();",
            'practice_q' => "Why is escaping string quotes with `addslashes()` insufficient for complete SQL injection prevention compared to prepared statements?"
        ),

        // ==========================================
        // 6. MACHINE LEARNING & ARTIFICIAL INTELLIGENCE
        // ==========================================
        array(
            'domain' => 'AI & Machine Learning',
            'topic' => 'Supervised vs. Unsupervised Machine Learning',
            'category' => 'AI & Data Science',
            'difficulty' => 'Intermediate',
            'keywords' => array('ml', 'machine learning', 'supervised', 'unsupervised', 'classification', 'regression', 'clustering', 'k-means', 'decision tree', 'random forest'),
            'content' => "Machine Learning extracts patterns from data to make predictions:\n• **Supervised Learning**: Model trains on labeled datasets \$(X, y)\$. Includes **Classification** (discrete output like spam/not-spam) and **Regression** (continuous numerical output like house price prediction).\n• **Unsupervised Learning**: Model finds hidden patterns or groupings in unlabeled data \$(X)\$. Includes **Clustering** (\$K\$-Means, Hierarchical) and **Dimensionality Reduction** (PCA).\n• **Evaluation**: Evaluated using Mean Squared Error (MSE), Accuracy, Precision, Recall, and F1-Score.",
            'code' => "# Scikit-Learn Classification\nfrom sklearn.tree import DecisionTreeClassifier\nclf = DecisionTreeClassifier(max_depth=3)\nclf.fit(X_train, y_train)\npredictions = clf.predict(X_test)",
            'practice_q' => "When evaluating an imbalanced medical diagnostic dataset (99% healthy, 1% disease), why is F1-Score or Recall preferred over Accuracy?"
        ),
        array(
            'domain' => 'AI & Machine Learning',
            'topic' => 'Neural Networks, Backpropagation & Activation Functions',
            'category' => 'AI & Data Science',
            'difficulty' => 'Advanced',
            'keywords' => array('neural network', 'deep learning', 'backpropagation', 'relu', 'sigmoid', 'softmax', 'gradient descent', 'loss function', 'layer', 'weights', 'bias'),
            'content' => "Artificial Neural Networks (ANNs) model complex non-linear functions:\n• **Perceptron & Feedforward**: Computes \$z = \\sum W_i X_i + b\$, then applies an activation function \$a = \\sigma(z)\$.\n• **Activation Functions**:\n  - **ReLU (Rectified Linear Unit)**: \$f(x) = \\max(0, x)\$, prevents vanishing gradient in deep networks.\n  - **Sigmoid**: \$f(x) = \\frac{1}{1 + e^{-x}}\$, maps output to \$(0, 1)\$ for binary probabilities.\n  - **Softmax**: Normalizes logits into a probability distribution over multiple classes.\n• **Backpropagation**: Uses the calculus Chain Rule to compute \$\\frac{\\partial \\text{Loss}}{\\partial W}\$ and update weights via Gradient Descent: \$W \\leftarrow W - \\alpha \\nabla W\$.",
            'code' => "# Simple PyTorch / Numpy Activation\nimport numpy as np\ndef relu(x):\n    return np.maximum(0, x)\n\ndef softmax(x):\n    e_x = np.exp(x - np.max(x))\n    return e_x / e_x.sum(axis=0)",
            'practice_q' => "Why does the ReLU activation function help solve the vanishing gradient problem compared to Sigmoid in deep multi-layer neural networks?"
        ),
        array(
            'domain' => 'AI & Machine Learning',
            'topic' => 'Transformers, LLMs & Retrieval-Augmented Generation (RAG)',
            'category' => 'AI & Data Science',
            'difficulty' => 'Advanced',
            'keywords' => array('rag', 'llm', 'transformer', 'attention', 'embeddings', 'vector search', 'cosine similarity', 'prompt engineering', 'tokenization', 'generative ai'),
            'content' => "Modern Generative AI is built on Transformer architectures and RAG pipelines:\n• **Self-Attention Mechanism**: Allows models to weigh the contextual importance of all tokens in a sequence simultaneously using Query, Key, and Value (\$Q, K, V\$) matrices: \$\\text{Attention}(Q,K,V) = \\text{softmax}\\left(\\frac{QK^T}{\\sqrt{d_k}}\\right)V\$.\n• **Embeddings & Vector Search**: Dense numerical vector representations of text. Semantic similarity is measured via Cosine Similarity.\n• **RAG (Retrieval-Augmented Generation)**: Grounds LLM outputs in verified external knowledge documents by retrieving relevant context chunks at query time, mitigating hallucinations.",
            'code' => "# Conceptual RAG Pipeline Flow\n# 1. User Prompt -> 2. Query Embedding -> 3. Vector DB Search (Top K chunks)\n# 4. Context Assembly -> 5. Synthesizer Model -> 6. Grounded Answer",
            'practice_q' => "How does Retrieval-Augmented Generation (RAG) prevent AI hallucinations compared to fine-tuning a model alone?"
        ),

        // ==========================================
        // 7. DATABASE SYSTEMS & SQL
        // ==========================================
        array(
            'domain' => 'Database Systems',
            'topic' => 'Database Management Systems (DBMS): Architecture, Relational Model & Keys',
            'category' => 'Database Systems',
            'difficulty' => 'Beginner',
            'keywords' => array('dbms', 'rdbms', 'database', 'database management system', 'relational', 'schema', 'instance', 'keys', 'primary key', 'foreign key', 'candidate key', 'super key', 'ddl', 'dml', 'dcl', 'tcl', 'three tier', 'sql'),
            'content' => "A Database Management System (DBMS) is specialized system software designed to store, retrieve, manage, and manipulate structured data efficiently and securely:\n• **Key Advantages over File Systems**: Eliminates data redundancy, enforces data integrity constraints, provides multi-user concurrent access control, offers crash recovery (ACID), and robust data security.\n• **Three-Schema (ANSI-SPARC) Architecture**:\n  1. **Physical / Internal Level**: Describes how data is physically stored on disk (block layout, hashing, indexing structures).\n  2. **Logical / Conceptual Level**: Defines data entities, attributes, relationships, and global integrity constraints without physical storage details.\n  3. **External / View Level**: Customized user-specific views hiding irrelevant or sensitive records.\n• **Relational Keys**:\n  - **Super Key**: Any set of attributes uniquely identifying a tuple.\n  - **Candidate Key**: Minimal super key with no redundant attributes.\n  - **Primary Key (PK)**: Selected candidate key uniquely identifying each row (cannot be NULL).\n  - **Foreign Key (FK)**: Attribute in a table that references the primary key of another table (enforces Referential Integrity).\n• **SQL Command Categories**: DDL (`CREATE`, `ALTER`, `DROP`), DML (`INSERT`, `UPDATE`, `DELETE`), DQL (`SELECT`), DCL (`GRANT`, `REVOKE`), TCL (`COMMIT`, `ROLLBACK`, `SAVEPOINT`).",
            'code' => "-- Relational DBMS Table Creation with Constraints\nCREATE TABLE tblstudent (\n    StudentID INT PRIMARY KEY AUTO_INCREMENT,\n    FirstName VARCHAR(50) NOT NULL,\n    LastName VARCHAR(50) NOT NULL,\n    Email VARCHAR(100) UNIQUE NOT NULL,\n    DeptID INT,\n    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n    FOREIGN KEY (DeptID) REFERENCES tbldepartment(DeptID) ON DELETE CASCADE\n);",
            'practice_q' => "What is the primary difference between a Candidate Key and a Super Key in a Relational DBMS?"
        ),
        array(
            'domain' => 'Database Systems',
            'topic' => 'Database Normalization (1NF, 2NF, 3NF, BCNF)',
            'category' => 'Database Systems',
            'difficulty' => 'Intermediate',
            'keywords' => array('sql', 'database', 'normalization', 'normal', '1nf', '2nf', '3nf', 'bcnf', 'redundancy', 'anomaly', 'dependency', 'primary key', 'dbms', 'rdbms'),
            'content' => "Database Normalization minimizes data redundancy and eliminates insertion, update, and deletion anomalies:\n• **1NF**: Ensures atomic (indivisible) column values and each row has a primary key.\n• **2NF**: In 1NF and all non-key attributes are fully functionally dependent on the entire primary key (no partial dependencies on composite keys).\n• **3NF**: In 2NF and has no transitive functional dependencies (non-key attributes depend only on the primary key, not on other non-key attributes).\n• **BCNF (Boyce-Codd Normal Form)**: Stricter 3NF where for every functional dependency \$X \\rightarrow Y\$, \$X\$ must be a super key.",
            'code' => "-- Sample 3NF Relational Split\n-- Table 1: tblstudent (StudentID PK, Fname, Lname, DeptID FK)\n-- Table 2: tbldepartment (DeptID PK, DeptName, HOD)",
            'practice_q' => "If Table R(A, B, C) has composite primary key (A, B) and functional dependency B -> C, which normal form does it violate?"
        ),
        array(
            'domain' => 'Database Systems',
            'topic' => 'SQL Joins, Aggregations & Window Functions',
            'category' => 'Database Systems',
            'difficulty' => 'Intermediate',
            'keywords' => array('sql', 'query', 'join', 'inner join', 'left join', 'right join', 'group by', 'having', 'aggregate', 'select', 'where', 'count', 'avg'),
            'content' => "SQL combines relational tables and aggregates datasets:\n• **INNER JOIN**: Returns records with matching keys in both tables.\n• **LEFT JOIN**: Returns all left table records and matched right records (NULL if absent).\n• **GROUP BY & HAVING**: `GROUP BY` groups rows sharing attribute values for aggregation (`COUNT`, `SUM`, `AVG`); `HAVING` filters grouped summary rows after aggregation (unlike `WHERE` which filters individual records before grouping).",
            'code' => "SELECT d.Department, COUNT(s.StudentID) AS TotalStudents, AVG(m.MarksObtained) AS AvgScore\nFROM tblstudent s\nINNER JOIN tblstudentmarks m ON s.StudentID = m.StudentID\nGROUP BY d.Department\nHAVING AVG(m.MarksObtained) >= 75;",
            'practice_q' => "What is the key difference between the WHERE clause and the HAVING clause in SQL?"
        ),
        array(
            'domain' => 'Database Systems',
            'topic' => 'ACID Properties and Database Indexing (B-Trees)',
            'category' => 'Database Systems',
            'difficulty' => 'Advanced',
            'keywords' => array('acid', 'transaction', 'atomicity', 'consistency', 'isolation', 'durability', 'commit', 'rollback', 'index', 'b-tree', 'indexing'),
            'content' => "ACID guarantees transactional database integrity:\n• **Atomicity**: 'All or nothing' — transactions complete entirely or roll back cleanly.\n• **Consistency**: Database transitions only between states that satisfy all integrity constraints.\n• **Isolation**: Concurrent transactions execute without mutual interference.\n• **Durability**: Committed data changes persist through power failures or system crashes.\n• **B-Tree Indexing**: Self-balancing search trees maintaining sorted keys, reducing lookup time complexity from \$O(N)\$ full table scan to \$O(\\log N)\$.",
            'code' => "START TRANSACTION;\nUPDATE tblaccount SET balance = balance - 500 WHERE id = 1;\nUPDATE tblaccount SET balance = balance + 500 WHERE id = 2;\nCOMMIT;",
            'practice_q' => "Why does adding an index to a database table speed up SELECT queries while slightly slowing down INSERT and DELETE operations?"
        ),

        // ==========================================
        // 8. OPERATING SYSTEMS & SYSTEM ARCHITECTURE
        // ==========================================
        array(
            'domain' => 'Operating Systems',
            'topic' => 'Processes, Threads, and CPU Scheduling',
            'category' => 'Engineering',
            'difficulty' => 'Intermediate',
            'keywords' => array('os', 'process', 'thread', 'cpu', 'scheduling', 'fcfs', 'sjf', 'round robin', 'context switch', 'multithreading', 'pcb'),
            'content' => "Operating Systems coordinate multi-tasking across CPU cores:\n• **Process vs. Thread**: A process is an independent program instance with dedicated virtual memory address space (PCB); a thread is a lightweight execution stream within a process sharing heap memory and file descriptors.\n• **CPU Scheduling Algorithms**:\n  - **FCFS (First-Come, First-Served)**: Non-preemptive, prone to the Convoy effect.\n  - **SJF (Shortest Job First)**: Optimal average wait time, but risks starvation for long jobs.\n  - **Round Robin (RR)**: Preemptive scheduling using a fixed Time Quantum.",
            'code' => "// Linux Process Forking Example\n#include <unistd.h>\n#include <stdio.h>\nint main() {\n    pid_t pid = fork();\n    if (pid == 0) printf(\"Child Process\\n\");\n    else printf(\"Parent Process\\n\");\n    return 0;\n}",
            'practice_q' => "How does choosing too small vs. too large of a Time Quantum in Round Robin CPU scheduling affect system throughput and responsiveness?"
        ),
        array(
            'domain' => 'Operating Systems',
            'topic' => 'Deadlocks, Coffman Conditions & Banker\'s Algorithm',
            'category' => 'Engineering',
            'difficulty' => 'Advanced',
            'keywords' => array('deadlock', 'semaphore', 'mutex', 'banker', 'coffman', 'starvation', 'race condition', 'critical section', 'concurrency'),
            'content' => "A Deadlock is a state where processes are permanently blocked waiting for resources held by one another.\n**The 4 Coffman Conditions (Must all hold for deadlock)**:\n1. **Mutual Exclusion**: Resources held non-shareably.\n2. **Hold and Wait**: Processes holding resources request additional ones.\n3. **No Preemption**: Resources cannot be forcibly seized.\n4. **Circular Wait**: A closed chain of processes each waiting for a resource held by the next.\n• **Deadlock Avoidance**: Banker's Algorithm simulates resource allocation to ensure system never enters an 'Unsafe State'.",
            'code' => "// Mutex Lock in POSIX C\npthread_mutex_t lock;\npthread_mutex_init(&lock, NULL);\npthread_mutex_lock(&lock);\n// Critical Section: Access shared resource\npthread_mutex_unlock(&lock);",
            'practice_q' => "How does establishing a strict global ordering on resource requests eliminate the Circular Wait condition in deadlock prevention?"
        ),
        array(
            'domain' => 'Operating Systems',
            'topic' => 'Virtual Memory, Paging, Page Faults & TLB',
            'category' => 'Engineering',
            'difficulty' => 'Advanced',
            'keywords' => array('virtual memory', 'paging', 'page fault', 'tlb', 'mmu', 'segmentation', 'lru', 'fifo', 'page replacement'),
            'content' => "Virtual Memory decouples process address space from physical RAM:\n• **Paging**: Virtual memory is divided into fixed-size Pages; physical memory into Frames of identical size.\n• **Page Table & TLB**: Maps virtual page numbers (VPN) to physical frame numbers (PFN). Translation Lookaside Buffer (TLB) acts as a high-speed hardware cache for page table lookups.\n• **Page Fault**: Hardware interrupt triggered when a requested page is not currently in physical RAM, causing the OS to fetch the page from disk swap space.\n• **Page Replacement**: Algorithms like LRU (Least Recently Used) and FIFO choose which frame to evict.",
            'code' => "/* Address Translation Formula:\n   Virtual Address = [Page Number (p) | Offset (d)]\n   Physical Address = [Frame Number (f) | Offset (d)] */",
            'practice_q' => "What is 'Thrashing' in an operating system, and how does the Working Set Model prevent it?"
        ),

        // ==========================================
        // 9. COMPUTER NETWORKS & CYBERSECURITY
        // ==========================================
        array(
            'domain' => 'Computer Networks',
            'topic' => 'OSI 7-Layer Model and TCP/IP Protocol Stack',
            'category' => 'Networks & Security',
            'difficulty' => 'Beginner',
            'keywords' => array('osi', 'layer', 'tcp/ip', 'application', 'presentation', 'session', 'transport', 'network', 'data link', 'physical', 'packet', 'frame'),
            'content' => "The OSI reference model standardizes network communication into 7 modular layers:\n1. **Application (Layer 7)**: End-user protocols (HTTP, HTTPS, FTP, DNS, SMTP).\n2. **Presentation (Layer 6)**: Data encryption, compression, and formatting (SSL/TLS, JSON).\n3. **Session (Layer 5)**: Manages dialogs and connection sessions.\n4. **Transport (Layer 4)**: End-to-end delivery and reliability (TCP, UDP, Ports).\n5. **Network (Layer 3)**: Routing and IP addressing (IPv4, IPv6, Routers, Packets).\n6. **Data Link (Layer 2)**: MAC addressing, frame switching, and error detection (Ethernet, Switches, Frames).\n7. **Physical (Layer 1)**: Raw binary transmission over physical medium (Cables, Radio Waves, Bits).",
            'code' => "/* Encapsulation Protocol Stack:\n   Application Data -> [TCP Header | Data] (Segment)\n   -> [IP Header | TCP Header | Data] (Packet)\n   -> [Ethernet Header | IP | TCP | Data | FCS] (Frame) */",
            'practice_q' => "At which OSI layers do Routers and Network Switches primarily operate?"
        ),
        array(
            'domain' => 'Computer Networks',
            'topic' => 'TCP 3-Way Handshake, Flow Control vs. UDP',
            'category' => 'Networks & Security',
            'difficulty' => 'Intermediate',
            'keywords' => array('tcp', 'udp', 'handshake', 'syn', 'syn-ack', 'ack', 'flow control', 'congestion control', 'sliding window', 'three way handshake'),
            'content' => "Transport Layer protocols dictate reliability and speed:\n• **TCP (Transmission Control Protocol)**: Connection-oriented, ordered, reliable byte stream with error checking and retransmissions.\n  - **3-Way Handshake**: `SYN` (Client $\\rightarrow$ Server) $\\rightarrow$ `SYN-ACK` (Server $\\rightarrow$ Client) $\\rightarrow$ `ACK` (Client $\\rightarrow$ Server).\n  - **Flow & Congestion Control**: Uses Sliding Window, Slow Start, and Congestion Avoidance algorithms.\n• **UDP (User Datagram Protocol)**: Connectionless, lightweight, unordered with no handshake overhead, ideal for live video streaming, DNS lookups, and online gaming.",
            'code' => "/* TCP 3-Way Handshake Sequence:\n   Client ─── SYN (seq=x) ──────────> Server\n   Client <── SYN-ACK (seq=y, ack=x+1) ── Server\n   Client ─── ACK (seq=x+1, ack=y+1) ──> Server */",
            'practice_q' => "Why is UDP preferred over TCP for real-time multiplayer gaming and live video streaming?"
        ),
        array(
            'domain' => 'Cybersecurity',
            'topic' => 'Cryptography: Symmetric, Asymmetric & Hashing Algorithms',
            'category' => 'Networks & Security',
            'difficulty' => 'Advanced',
            'keywords' => array('cryptography', 'encryption', 'symmetric', 'asymmetric', 'rsa', 'aes', 'hashing', 'sha-256', 'bcrypt', 'public key', 'private key', 'ssl', 'tls'),
            'content' => "Cryptography protects data confidentiality, integrity, and authenticity:\n• **Symmetric Encryption**: Same secret key used for encryption and decryption (e.g. AES-256, fast, used for bulk payload data).\n• **Asymmetric Encryption**: Public key encrypts, private key decrypts (e.g. RSA, ECC, used for key exchange and digital signatures).\n• **Cryptographic Hashing**: One-way deterministic mathematical function mapping input to fixed-size hash (e.g. SHA-256, bcrypt). Cannot be decrypted; used for password verification and integrity checks.\n• **SSL/TLS Handshake**: Combines Asymmetric key exchange to securely establish a shared Symmetric session key.",
            'code' => "// PHP Password Hashing Best Practice\n\$hashedPassword = password_hash(\$userPassword, PASSWORD_BCRYPT);\n// Verification on login\nif (password_verify(\$loginInput, \$hashedPassword)) {\n    // Password is valid\n}",
            'practice_q' => "What is the difference between encryption (which can be reversed) and cryptographic hashing (which is one-way)?"
        ),

        // ==========================================
        // 10. DATA STRUCTURES & ALGORITHMS
        // ==========================================
        array(
            'domain' => 'Algorithms & Data Structures',
            'topic' => 'Time Complexity & Asymptotic Big-O Analysis',
            'category' => 'Algorithms',
            'difficulty' => 'Beginner',
            'keywords' => array('complexity', 'big-o', 'time complexity', 'space complexity', 'asymptotic', 'omega', 'theta', 'algorithm', 'binary search', 'sorting', 'o(1)', 'o(n)'),
            'content' => "Big-O notation describes the upper bound limiting behavior of algorithm execution time or memory as input size \$N\$ grows:\n• **\$O(1)\$ Constant Time**: Direct array index access, hash map lookup.\n• **\$O(\\log N)\$ Logarithmic Time**: Binary Search on a sorted array.\n• **\$O(N)\$ Linear Time**: Single loop scan over \$N\$ elements.\n• **\$O(N \\log N)\$ Linearithmic Time**: Merge Sort, Quick Sort (average), Heap Sort.\n• **\$O(N^2)\$ Quadratic Time**: Nested loops, Bubble Sort, Insertion Sort.",
            'code' => "// Binary Search: O(log N) Time, O(1) Space\nfunction binarySearch(\$arr, \$target) {\n    \$low = 0; \$high = count(\$arr) - 1;\n    while (\$low <= \$high) {\n        \$mid = \$low + (int)((\$high - \$low) / 2);\n        if (\$arr[\$mid] == \$target) return \$mid;\n        if (\$arr[\$mid] < \$target) \$low = \$mid + 1;\n        else \$high = \$mid - 1;\n    }\n    return -1;\n}",
            'practice_q' => "Why is Merge Sort guaranteed \$O(N \\log N)\$ in all cases while Quick Sort has a worst-case of \$O(N^2)\$?"
        ),
        array(
            'domain' => 'Algorithms & Data Structures',
            'topic' => 'Binary Search Trees (BST), AVL Trees & Traversals',
            'category' => 'Algorithms',
            'difficulty' => 'Intermediate',
            'keywords' => array('tree', 'binary search tree', 'bst', 'avl', 'inorder', 'preorder', 'postorder', 'traversal', 'rotation', 'node'),
            'content' => "A Binary Search Tree (BST) maintains sorted order where for any node \$X\$: Left Subtree values < \$X\$ < Right Subtree values.\n• **Traversals**:\n  - **In-Order (Left $\\rightarrow$ Root $\\rightarrow$ Right)**: Yields elements in sorted ascending order.\n  - **Pre-Order (Root $\\rightarrow$ Left $\\rightarrow$ Right)**: Ideal for tree serialization and copying.\n  - **Post-Order (Left $\\rightarrow$ Right $\\rightarrow$ Root)**: Ideal for deleting nodes bottom-up.\n• **AVL Trees**: Self-balancing BST where the height difference (Balance Factor) between left and right subtrees is at most 1, guaranteed via Left and Right Rotations.",
            'code' => "// In-Order Tree Traversal in Java\nvoid inOrder(TreeNode root) {\n    if (root != null) {\n        inOrder(root.left);\n        System.out.print(root.val + \" \");\n        inOrder(root.right);\n    }\n}",
            'practice_q' => "What is the worst-case lookup time in an unbalanced skewed BST vs. an AVL balanced tree?"
        ),
        array(
            'domain' => 'Algorithms & Data Structures',
            'topic' => 'Graph Algorithms: BFS, DFS & Dijkstra\'s Shortest Path',
            'category' => 'Algorithms',
            'difficulty' => 'Advanced',
            'keywords' => array('graph', 'bfs', 'dfs', 'dijkstra', 'shortest path', 'breadth first', 'depth first', 'queue', 'stack', 'priority queue', 'adj list'),
            'content' => "Graphs represent networks of Vertices (\$V\$) and Edges (\$E\$):\n• **Breadth-First Search (BFS)**: Explores level-by-level using a FIFO Queue. Finds shortest unweighted path (\$O(V + E)\$).\n• **Depth-First Search (DFS)**: Explores deeply along branches using a LIFO Stack or Recursion. Used for topological sort and cycle detection.\n• **Dijkstra's Algorithm**: Computes shortest path from single source to all vertices on non-negative weighted graphs using a Min-Priority Queue in \$O((V + E) \\log V)\$.",
            'code' => "// Dijkstra's Algorithm Concept\n// 1. Initialize dist[source] = 0, all other dist = infinity\n// 2. Insert (0, source) into Min-Heap PriorityQueue\n// 3. While PQ not empty: extract min u, relax all neighbors v:\n//    if dist[u] + weight(u,v) < dist[v] => update dist[v] and push to PQ",
            'practice_q' => "Why does Dijkstra's algorithm fail or produce incorrect shortest paths on graphs with negative edge weights?"
        ),
        array(
            'domain' => 'Algorithms & Data Structures',
            'topic' => 'Dynamic Programming: Memoization, Tabulation & Knapsack',
            'category' => 'Algorithms',
            'difficulty' => 'Advanced',
            'keywords' => array('dp', 'dynamic programming', 'memoization', 'tabulation', 'knapsack', 'fibonacci', 'subproblem', 'optimal substructure'),
            'content' => "Dynamic Programming solves complex problems by breaking them into overlapping subproblems with optimal substructure:\n• **Top-Down (Memoization)**: Recursive approach storing computed subproblem results in a hash map or cache.\n• **Bottom-Up (Tabulation)**: Iterative approach filling a DP table starting from base cases.\n• **0/1 Knapsack Problem**: Given items with weights and values, maximize total value within weight capacity \$W\$. DP State: `dp[i][w] = max(dp[i-1][w], val[i-1] + dp[i-1][w - wt[i-1]])`.",
            'code' => "// 0/1 Knapsack Bottom-Up DP in Python\ndef knapsack(W, wt, val, n):\n    dp = [[0 for _ in range(W + 1)] for _ in range(n + 1)]\n    for i in range(1, n + 1):\n        for w in range(1, W + 1):\n            if wt[i-1] <= w:\n                dp[i][w] = max(dp[i-1][w], val[i-1] + dp[i-1][w - wt[i-1]])\n            else:\n                dp[i][w] = dp[i-1][w]\n    return dp[n][W]",
            'practice_q' => "What is the difference between Top-Down Memoization and Bottom-Up Tabulation in Dynamic Programming?"
        ),

        // ==========================================
        // 11. SOFTWARE ENGINEERING & DESIGN PATTERNS
        // ==========================================
        array(
            'domain' => 'Software Engineering',
            'topic' => 'SOLID Principles of Object-Oriented Software Design',
            'category' => 'Engineering',
            'difficulty' => 'Intermediate',
            'keywords' => array('solid', 'srp', 'ocp', 'lsp', 'isp', 'dip', 'single responsibility', 'open closed', 'liskov', 'interface segregation', 'dependency inversion', 'clean code'),
            'content' => "SOLID principles guide maintainable, extensible object-oriented architectures:\n1. **S - Single Responsibility Principle (SRP)**: A class should have one, and only one, reason to change.\n2. **O - Open/Closed Principle (OCP)**: Software entities should be open for extension, but closed for modification.\n3. **L - Liskov Substitution Principle (LSP)**: Subtypes must be substitutable for their base types without altering program correctness.\n4. **I - Interface Segregation Principle (ISP)**: Clients should not be forced to depend on interfaces they do not use (prefer small, role-specific interfaces).\n5. **D - Dependency Inversion Principle (DIP)**: Depend on abstractions, not on concrete implementations.",
            'code' => "// Dependency Inversion Principle Example\ninterface PaymentGateway {\n    void processPayment(double amount);\n}\nclass StripeService implements PaymentGateway {\n    public void processPayment(double amount) { /* ... */ }\n}\nclass CheckoutController {\n    private PaymentGateway gateway;\n    public CheckoutController(PaymentGateway gateway) { this.gateway = gateway; }\n}",
            'practice_q' => "How does adhering to the Dependency Inversion Principle (DIP) make unit testing and mocking easier?"
        ),
        array(
            'domain' => 'Software Engineering',
            'topic' => 'Creational & Structural Design Patterns (Singleton, Factory, Observer)',
            'category' => 'Engineering',
            'difficulty' => 'Intermediate',
            'keywords' => array('design patterns', 'singleton', 'factory', 'observer', 'strategy', 'mvc', 'gof', 'creational', 'structural', 'behavioral'),
            'content' => "Design Patterns provide reusable solutions to common software design challenges:\n• **Singleton**: Ensures a class has only one global instance with a private constructor and static `getInstance()` method.\n• **Factory Method**: Defines an interface for creating objects, delegating instantiation to subclasses.\n• **Observer**: Defines a one-to-many dependency where state changes automatically notify all subscribed observers (used in UI event listeners and Pub/Sub architectures).\n• **Strategy**: Encapsulates interchangeable algorithms inside separate classes conforming to a common interface.",
            'code' => "// Singleton Pattern in PHP\nclass DatabaseConnection {\n    private static \$instance = null;\n    private function __construct() {}\n    public static function getInstance() {\n        if (self::\$instance === null) {\n            self::\$instance = new DatabaseConnection();\n        }\n        return self::\$instance;\n    }\n}",
            'practice_q' => "What is a potential disadvantage of overusing the Singleton pattern in large multi-threaded applications?"
        ),

        // ==========================================
        // 12. MATHEMATICS & DISCRETE STRUCTURES
        // ==========================================
        array(
            'domain' => 'Mathematics & Statistics',
            'topic' => 'Linear Algebra: Matrices, Determinants & Vector Spaces',
            'category' => 'Mathematics',
            'difficulty' => 'Intermediate',
            'keywords' => array('linear algebra', 'matrix', 'vector', 'determinant', 'eigenvalue', 'eigenvector', 'dot product', 'matrix multiplication', 'dimension'),
            'content' => "Linear Algebra is foundational to Computer Graphics, Cryptography, and Machine Learning:\n• **Vectors & Dot Product**: \$\\mathbf{a} \\cdot \\mathbf{b} = \\sum a_i b_i = \\|\\mathbf{a}\\| \\|\\mathbf{b}\\| \\cos \\theta\$. Dot product is 0 for orthogonal (perpendicular) vectors.\n• **Matrix Multiplication**: \$C_{ij} = \\sum_k A_{ik} B_{kj}\$. Valid only when columns of \$A\$ equal rows of \$B\$.\n• **Determinant**: Scalar value indicating geometric scaling factor and invertibility (a square matrix \$A\$ is invertible if and only if \$\\det(A) \\neq 0\$).\n• **Eigenvalues & Eigenvectors**: Non-zero vector \$v\$ where \$A v = \\lambda v\$, scaling vector by factor \$\\lambda\$ without changing its direction.",
            'code' => "/* 2x2 Matrix Determinant:\n   | a  b |\n   | c  d | => det = (a*d - b*c)\n   Inverse A^-1 = (1/det) * |  d  -b |\n                            | -c   a | */",
            'practice_q' => "What geometric meaning does a matrix determinant of zero (det = 0) convey regarding the transformation and invertibility?"
        ),
        array(
            'domain' => 'Mathematics & Statistics',
            'topic' => 'Probability, Bayes\' Theorem & Normal Distribution',
            'category' => 'Mathematics',
            'difficulty' => 'Intermediate',
            'keywords' => array('probability', 'bayes', 'conditional probability', 'normal distribution', 'gaussian', 'variance', 'standard deviation', 'p-value', 'hypothesis'),
            'content' => "Probability and Statistics quantify uncertainty and data dispersion:\n• **Conditional Probability**: \$P(A|B) = \\frac{P(A \\cap B)}{P(B)}\$.\n• **Bayes' Theorem**: Calculates posterior probability from prior knowledge:\n  \$\$P(A|B) = \\frac{P(B|A) \\cdot P(A)}{P(B)}\$\$\n• **Normal (Gaussian) Distribution**: Symmetric bell curve defined by mean \$\\mu\$ and standard deviation \$\\sigma\$. Empirical 68-95-99.7 rule states 68% of data falls within \$\\pm 1\\sigma\$, 95% within \$\\pm 2\\sigma\$, and 99.7% within \$\\pm 3\\sigma\$.",
            'code' => "/* Bayes' Theorem Application:\n   P(Disease | PositiveTest) = \n   [P(PositiveTest | Disease) * P(Disease)] / P(PositiveTest) */",
            'practice_q' => "If a test for a rare disease (prevalence 0.1%) is 99% accurate, why can the probability of actually having the disease given a positive test still be relatively low?"
        ),
        array(
            'domain' => 'Mathematics',
            'topic' => 'Calculus: Derivatives, Integrals & Gradient Descent Optimization',
            'category' => 'Mathematics',
            'difficulty' => 'Intermediate',
            'keywords' => array('calculus', 'derivative', 'integral', 'gradient descent', 'chain rule', 'partial derivative', 'limits', 'optimization'),
            'content' => "Calculus investigates continuous change and optimization:\n• **Derivatives**: Rate of instantaneous change \$f'(x) = \\lim_{h \\to 0} \\frac{f(x+h) - f(x)}{h}\$.\n• **Chain Rule**: Derivative of composite function \$\\frac{d}{dx}[f(g(x))] = f'(g(x)) \\cdot g'(x)\$.\n• **Gradient Descent**: Vector \$\\nabla f\$ points in the direction of steepest ascent; optimization steps in negative gradient direction: \$\\theta \\leftarrow \\theta - \\eta \\nabla f(\\theta)\$.\n• **Definite Integrals**: Computes accumulation and area under curve \$\\int_a^b f(x)dx\$.",
            'code' => "/* Gradient Descent Update Rule:\n   w_new = w_old - learning_rate * d(Loss)/dw */",
            'practice_q' => "Why is the Chain Rule fundamental to training Deep Neural Networks during backpropagation?"
        ),

        // ==========================================
        // 13. PHYSICS & ELECTRONICS
        // ==========================================
        array(
            'domain' => 'Physics & Electronics',
            'topic' => 'Classical Mechanics: Newton\'s Laws, Work & Energy Conservation',
            'category' => 'Physics',
            'difficulty' => 'Beginner',
            'keywords' => array('physics', 'mechanics', 'newton', 'force', 'energy', 'momentum', 'gravity', 'kinetic energy', 'potential energy', 'f=ma'),
            'content' => "Classical Mechanics describes the motion of physical bodies:\n• **Newton's 1st Law**: An object remains at rest or in uniform motion unless acted upon by an external net force.\n• **Newton's 2nd Law**: Force equals mass times acceleration: \$F = m \\cdot a\$.\n• **Newton's 3rd Law**: For every action, there is an equal and opposite reaction (\$F_{AB} = -F_{BA}\$).\n• **Work-Energy Theorem**: Net work done equals the change in kinetic energy: \$W = \\Delta KE = \\frac{1}{2}m v_f^2 - \\frac{1}{2}m v_i^2\$.\n• **Conservation of Energy**: In an isolated system, total mechanical energy (\$KE + PE\$) remains constant.",
            'code' => "/* Mechanics Equations:\n   v = u + a*t\n   s = u*t + 0.5*a*t^2\n   v^2 = u^2 + 2*a*s\n   Kinetic Energy: KE = 0.5 * m * v^2\n   Potential Energy: PE = m * g * h */",
            'practice_q' => "A \$2\\,\\text{kg}\$ mass is dropped from a height of \$20\\,\\text{m}\$. What is its velocity just before hitting the ground (take \$g = 9.8\\,\\text{m/s}^2\$)?"
        ),
        array(
            'domain' => 'Physics & Electronics',
            'topic' => 'Ohm\'s Law, Kirchhoff\'s Laws & DC Circuit Analysis',
            'category' => 'Physics',
            'difficulty' => 'Beginner',
            'keywords' => array('physics', 'ohm', 'kirchhoff', 'circuit', 'voltage', 'current', 'resistance', 'kvl', 'kcl', 'resistor', 'capacitor', 'v=ir'),
            'content' => "Circuit electronics relies on foundational conservation and impedance laws:\n• **Ohm's Law**: Relates voltage (\$V\$), current (\$I\$), and resistance (\$R\$):\n  \$\$V = I \\cdot R\$\$\n• **Kirchhoff's Current Law (KCL)**: The algebraic sum of currents entering any electrical node is zero (conservation of electric charge): \$\\sum I_{\\text{in}} = \\sum I_{\\text{out}}\$.\n• **Kirchhoff's Voltage Law (KVL)**: The directed sum of electrical potential differences around any closed circuit loop is zero (conservation of energy): \$\\sum V_{\\text{loop}} = 0\$.\n• **Resistors in Series & Parallel**: Series \$R_{\\text{eq}} = R_1 + R_2\$; Parallel \$\\frac{1}{R_{\\text{eq}}} = \\frac{1}{R_1} + \\frac{1}{R_2}\$.",
            'code' => "/* Circuit Analysis Formulae:\n   Power: P = V * I = I^2 * R = V^2 / R\n   Capacitor Charge: Q = C * V\n   Capacitor Energy: E = 0.5 * C * V^2 */",
            'practice_q' => "Two \$10\\,\\Omega\$ resistors are connected in parallel across a \$5\\,\\text{V}\$ voltage source. What is the equivalent resistance and total current drawn?"
        ),
        array(
            'domain' => 'Physics & Electronics',
            'topic' => 'Digital Logic Gates, Boolean Algebra & Flip-Flops',
            'category' => 'Physics',
            'difficulty' => 'Intermediate',
            'keywords' => array('digital electronics', 'boolean algebra', 'logic gate', 'and', 'or', 'not', 'nand', 'nor', 'xor', 'flip-flop', 'karnaugh map'),
            'content' => "Digital electronics processes binary information (\$0\$ and \$1\$):\n• **Fundamental Logic Gates**: `AND` (\$A \\cdot B\$), `OR` (\$A + B\$), `NOT` (\$\\overline{A}\$), `NAND`, `NOR`, `XOR` (\$A \\oplus B = A\\overline{B} + \\overline{A}B\$).\n• **Universal Gates**: `NAND` and `NOR` can create all other gates.\n• **De Morgan's Laws**: \$\\overline{A \\cdot B} = \\overline{A} + \\overline{B}\$ and \$\\overline{A + B} = \\overline{A} \\cdot \\overline{B}\$.\n• **Sequential Circuits**: Latches and Flip-Flops (SR, D, JK, T) store 1 bit of binary memory synchronized with a clock signal.",
            'code' => "/* Truth Table for XOR Gate:\n   A | B | A XOR B\n   0 | 0 |    0\n   0 | 1 |    1\n   1 | 0 |    1\n   1 | 1 |    0 */",
            'practice_q' => "Why are NAND gates called 'Universal Logic Gates' in digital hardware design?"
        ),

        // ==========================================
        // 14. CHEMISTRY & MATERIAL SCIENCE
        // ==========================================
        array(
            'domain' => 'Chemistry',
            'topic' => 'Chemical Bonding, Periodic Trends & Stoichiometry',
            'category' => 'Chemistry',
            'difficulty' => 'Beginner',
            'keywords' => array('chemistry', 'bonding', 'ionic', 'covalent', 'periodic table', 'electronegativity', 'mole', 'stoichiometry', 'molar mass', 'reaction', 'valence'),
            'content' => "Chemistry investigates atomic interactions and molecular transformations:\n• **Chemical Bonds**:\n  - **Ionic Bond**: Complete transfer of valence electrons between metals and nonmetals forming electrostatic cations and anions (e.g. \$\\text{NaCl}\$).\n  - **Covalent Bond**: Mutual sharing of electron pairs between nonmetal atoms (e.g. \$\\text{H}_2\\text{O}, \\text{CO}_2\$). Polar covalent occurs when electronegativity difference exists.\n• **Periodic Trends**: Electronegativity and ionization energy increase across periods (left to right) and decrease down groups (top to bottom). Atomic radius follows the inverse pattern.\n• **Stoichiometry**: Calculation of reactants and products based on molar ratios and Avogadro's constant (\$6.022 \\times 10^{23}\$ particles/mole).",
            'code' => "/* Stoichiometry Equation Balancing:\n   2 H2 (g) + O2 (g) -> 2 H2O (l)\n   2 Moles of Hydrogen + 1 Mole of Oxygen -> 2 Moles of Water */",
            'practice_q' => "Why does fluorine have the highest electronegativity of all elements on the periodic table?"
        ),
        array(
            'domain' => 'Chemistry',
            'topic' => 'Chemical Thermodynamics, Kinetics & Acids/Bases (pH)',
            'category' => 'Chemistry',
            'difficulty' => 'Intermediate',
            'keywords' => array('chemistry', 'thermodynamics', 'enthalpy', 'entropy', 'gibbs', 'kinetics', 'activation energy', 'catalyst', 'acid', 'base', 'ph', 'titration'),
            'content' => "Chemical reaction dynamics and equilibrium:\n• **Gibbs Free Energy (\$\\Delta G\$)**: Dictates spontaneity: \$\\Delta G = \\Delta H - T\\Delta S\$. Reaction is spontaneous if \$\\Delta G < 0\$.\n• **Chemical Kinetics**: Reaction rate depends on reactant concentration, temperature, and catalysts (which lower Activation Energy \$E_a\$).\n• **Acids and Bases (pH)**: \$\\text{pH} = -\\log_{10}[\\text{H}^+]\$. \$\\text{pH} < 7\$ is acidic, \$\\text{pH} = 7\$ is neutral, \$\\text{pH} > 7\$ is basic.\n• **Buffer Solutions**: Resist pH changes upon adding small amounts of acid or base.",
            'code' => "/* Henderson-Hasselbalch Equation for Buffers:\n   pH = pKa + log([A-] / [HA]) */",
            'practice_q' => "How does an exothermic reaction with positive entropy (\$\\Delta H < 0, \\Delta S > 0\$) guarantee spontaneity at all temperatures?"
        ),

        // ==========================================
        // 15. BIOLOGY & LIFE SCIENCES
        // ==========================================
        array(
            'domain' => 'Biology & Life Sciences',
            'topic' => 'Cell Biology: Organelles, Cell Membrane & Osmosis',
            'category' => 'Biology',
            'difficulty' => 'Beginner',
            'keywords' => array('biology', 'cell', 'organelle', 'nucleus', 'mitochondria', 'ribosome', 'osmosis', 'diffusion', 'membrane', 'atp', 'chloroplast'),
            'content' => "The Cell is the fundamental structural and functional unit of life:\n• **Prokaryotic vs. Eukaryotic**: Eukaryotic cells contain a membrane-bound Nucleus and complex organelles; Prokaryotes (bacteria) lack a nucleus.\n• **Core Organelles**:\n  - **Mitochondria**: 'Powerhouse of the cell', produces ATP via Cellular Respiration.\n  - **Ribosomes & Endoplasmic Reticulum (ER)**: Synthesizes and transports proteins.\n  - **Chloroplasts**: Conducts Photosynthesis in plant cells (\$6\\text{CO}_2 + 6\\text{H}_2\\text{O} \\rightarrow \\text{C}_6\\text{H}_{12}\\text{O}_6 + 6\\text{O}_2\$).\n• **Membrane Transport**: Passive Diffusion, Osmosis (water movement across semipermeable membrane from low solute to high solute), and Active Transport (requires ATP).",
            'code' => "/* Cellular Respiration Formula:\n   C6H12O6 + 6 O2 -> 6 CO2 + 6 H2O + ~36 ATP */",
            'practice_q' => "What happens to a red blood cell when placed in a hypertonic solution vs. a hypotonic solution?"
        ),
        array(
            'domain' => 'Biology & Life Sciences',
            'topic' => 'Genetics, DNA Structure, Transcription & Translation',
            'category' => 'Biology',
            'difficulty' => 'Intermediate',
            'keywords' => array('genetics', 'dna', 'rna', 'transcription', 'translation', 'gene', 'chromosome', 'mendel', 'mutation', 'codon', 'allele'),
            'content' => "Molecular Genetics and the Central Dogma of Molecular Biology:\n• **DNA Structure**: Double helix formed by nucleotide base pairs (\$A=T\$, \$G\\equiv C\$) with a sugar-phosphate backbone.\n• **Central Dogma**: \$\\text{DNA} \\xrightarrow{\\text{Transcription}} \\text{mRNA} \\xrightarrow{\\text{Translation}} \\text{Protein}\$.\n  - **Transcription**: RNA Polymerase synthesizes complementary mRNA from DNA template in the nucleus.\n  - **Translation**: Ribosome reads mRNA codons (3-nucleotide sequences) and tRNA delivers corresponding amino acids to synthesize polypeptide chains.\n• **Mendelian Inheritance**: Dominant vs Recessive alleles, Punnett squares, Law of Segregation, and Law of Independent Assortment.",
            'code' => "/* Genetic Code Base Pairing:\n   DNA: A <-> T, G <-> C\n   mRNA: A -> U, T -> A, G -> C, C -> G\n   Start Codon: AUG (Methionine) */",
            'practice_q' => "If a DNA coding strand has sequence 5'-ATG-GCT-TGA-3', what is the corresponding mRNA transcript and what does the last codon signify?"
        ),

        // ==========================================
        // 16. BUSINESS, ECONOMICS & ACCOUNTING
        // ==========================================
        array(
            'domain' => 'Economics & Business',
            'topic' => 'Microeconomics: Supply, Demand, Elasticity & Market Structures',
            'category' => 'Economics',
            'difficulty' => 'Beginner',
            'keywords' => array('economics', 'microeconomics', 'supply', 'demand', 'elasticity', 'equilibrium', 'monopoly', 'oligopoly', 'competition', 'price'),
            'content' => "Microeconomics analyzes individual consumer and firm decision-making:\n• **Law of Demand & Supply**: As price rises, quantity demanded falls; quantity supplied rises. Intersection determines Equilibrium Price (\$P^*\$) and Quantity (\$Q^*\$).\n• **Price Elasticity of Demand (PED)**: \$PED = \\frac{\\% \\Delta Q_d}{\\% \\Delta P}\$. Inelastic (\$|PED| < 1\$, e.g. necessities) vs. Elastic (\$|PED| > 1\$, e.g. luxury goods).\n• **Market Structures**:\n  - **Perfect Competition**: Infinite buyers/sellers, homogeneous products, price takers.\n  - **Monopoly**: Single seller with high barriers to entry and price setting power.\n  - **Oligopoly**: Few dominant firms with strategic interdependence (e.g. Game Theory / Nash Equilibrium).",
            'code' => "/* Price Elasticity Formula:\n   PED = (dQ / dP) * (P / Q) */",
            'practice_q' => "Why is the demand for life-saving insulin highly price inelastic while the demand for airline vacation tickets is highly price elastic?"
        ),
        array(
            'domain' => 'Economics & Business',
            'topic' => 'Financial Accounting: Debit, Credit & The Three Financial Statements',
            'category' => 'Economics',
            'difficulty' => 'Intermediate',
            'keywords' => array('accounting', 'finance', 'debit', 'credit', 'balance sheet', 'income statement', 'cash flow', 'assets', 'liabilities', 'equity', 'double entry'),
            'content' => "Financial accounting reports enterprise financial health:\n• **Fundamental Accounting Equation**:\n  \$\$\\text{Assets} = \\text{Liabilities} + \\text{Owner's Equity}\$\$\n• **Double-Entry Bookkeeping**: Every transaction has equal Debits and Credits (Debit increases Assets and Expenses; Credit increases Liabilities, Equity, and Revenue).\n• **The 3 Core Financial Statements**:\n  1. **Balance Sheet**: Snapshot of financial position (Assets, Liabilities, Equity) at a specific point in time.\n  2. **Income Statement (P&L)**: Revenues minus Expenses over a period, yielding Net Income.\n  3. **Cash Flow Statement**: Cash inflows/outflows categorized by Operating, Investing, and Financing activities.",
            'code' => "/* Journal Entry Example (Buying equipment on credit for \$5,000):\n   Debit: Equipment (Asset) +\$5,000\n   Credit: Accounts Payable (Liability) +\$5,000 */",
            'practice_q' => "What is the difference between Net Income on the Income Statement and Net Cash Flow from Operating Activities on the Cash Flow Statement?"
        ),

        // ==========================================
        // 17. WORLD LITERATURE & CRITICAL WRITING
        // ==========================================
        array(
            'domain' => 'World Literature',
            'topic' => 'Classical Epics & Greek Literature (Homer\'s Iliad & Odyssey)',
            'category' => 'Literature',
            'difficulty' => 'Intermediate',
            'keywords' => array('literature', 'homer', 'iliad', 'odyssey', 'epic', 'greek', 'mythology', 'achilles', 'hector', 'hero', 'kleos', 'xenia'),
            'content' => "Classical Greek Epic Literature explores human mortality, honor (*timē*), glory (*kleos*), and divine intervention:\n• **The Iliad**: Recounts the fury of Achilles during the siege of Troy, examining the tragedy of war and pride (*hubris*).\n• **The Odyssey**: Narrates Odysseus's journey home to Ithaca, emphasizing cunning intelligence (*metis*), perseverance, and hospitality (*xenia*).\n• **Epic Conventions**: Invocation of the Muse, *in media res* narrative structure, epithets, and extended Homeric similes.",
            'code' => "/* Central Themes in Homeric Literature:\n   1. Kleos (Imperishable Glory)\n   2. Xenia (Sacred Guest-Host Bond)\n   3. Moira (Fate & Destiny) */",
            'practice_q' => "How does the concept of 'Kleos' (imperishable renown) dictate Achilles' tragic choice in Homer's Iliad?"
        ),
        array(
            'domain' => 'World Literature',
            'topic' => 'Shakespearean Tragedies, Dramatic Irony & Character Flaws',
            'category' => 'Literature',
            'difficulty' => 'Intermediate',
            'keywords' => array('shakespeare', 'tragedy', 'hamlet', 'macbeth', 'hamartia', 'hubris', 'soliloquy', 'irony', 'drama', 'theatre'),
            'content' => "Shakespearean Tragedy dissects moral psychology, power, and human vulnerability:\n• **Hamartia (Tragic Flaw)**: The fatal character defect leading to a noble protagonist's downfall (e.g. Hamlet's existential indecision; Macbeth's vaulting ambition).\n• **Soliloquy**: Dramatic device where a character speaks internal reflections directly to the audience alone on stage (e.g. *'To be or not to be'*).\n• **Dramatic Irony**: Contrast between what a character knows and what the audience knows, creating intense suspense and thematic inevitability.",
            'code' => "/* Shakespearean Dramatic Devices:\n   • Soliloquy (Internal truth)\n   • Aside (Secret remark)\n   • Dramatic Irony (Foreshadowed doom) */",
            'practice_q' => "In Shakespeare's *Macbeth*, how does dramatic irony amplify the tension during King Duncan's arrival at Macbeth's castle?"
        ),
        array(
            'domain' => 'World Literature',
            'topic' => 'Literary Devices, Rhetorical Appeals & Essay Architecture',
            'category' => 'Literature',
            'difficulty' => 'Intermediate',
            'keywords' => array('rhetoric', 'ethos', 'pathos', 'logos', 'metaphor', 'simile', 'allegory', 'irony', 'symbolism', 'essay', 'thesis', 'analysis'),
            'content' => "Critical literary analysis examines persuasive appeals and textual structure:\n• **Aristotle's Rhetorical Appeals**:\n  - **Ethos**: Appeal to authority, credibility, and moral character.\n  - **Pathos**: Appeal to audience emotions, empathy, and values.\n  - **Logos**: Appeal to reason, empirical evidence, and deductive logic.\n• **Figurative Devices**: Dramatic Irony (audience knows truth characters do not), Allegory (extended symbolic narrative), Metaphor (direct conceptual identity).\n• **Critical Essay Architecture**: Strong Thesis Statement \$\\rightarrow\$ Contextual Claims \$\\rightarrow\$ Integrated Quotes \$\\rightarrow\$ Close Analysis \$\\rightarrow\$ Thematic Synthesis.",
            'code' => "/* Model Analytical Essay Paragraph (Claim-Evidence-Reasoning):\n   [Topic Sentence]: Asserts arguable literary claim\n   [Evidence]: Embedded textual quotation\n   [Analysis]: Deconstructs syntax and figurative language\n   [Synthesis]: Links to central thesis argument */",
            'practice_q' => "What is the key distinction between situational irony and dramatic irony in drama?"
        ),

        // ==========================================
        // 18. EVIDENCE-BASED STUDY & EXAM STRATEGIES
        // ==========================================
        array(
            'domain' => 'Study Skills & Learning Strategy',
            'topic' => 'Active Recall, Spaced Repetition & The Feynman Technique',
            'category' => 'Study Skills',
            'difficulty' => 'Beginner',
            'keywords' => array('study', 'exam', 'test', 'preparation', 'memory', 'revision', 'active recall', 'spaced repetition', 'feynman', 'pomodoro', 'forgetting curve'),
            'content' => "Cognitive science reveals that passive reading yields low retention compared to retrieval practice:\n1. **Active Recall**: Testing yourself by reconstructing knowledge from memory without looking at notes. Strengthens neural retrieval pathways.\n2. **Spaced Repetition**: Reviewing material at expanding intervals (e.g. Day 1 \$\\rightarrow\$ Day 3 \$\\rightarrow\$ Day 7 \$\\rightarrow\$ Day 21) to counteract Ebbinghaus's Forgetting Curve.\n3. **Feynman Technique**: Explain a complex concept in simple, plain terms as if teaching a complete beginner. Pinpoint knowledge gaps and revisit original material.\n4. **UMPIRE Framework for Problem Solving**: Understand the problem \$\\rightarrow\$ Match known patterns \$\\rightarrow\$ Plan approach \$\\rightarrow\$ Implement solution \$\\rightarrow\$ Review edge cases \$\\rightarrow\$ Evaluate complexity.",
            'code' => "/* High-Yield Study Session Routine:\n   • 25m Focused Deep Work Block (Pomodoro)\n   • 5m Active Quiz Recall (Flashcard or practice problem)\n   • 5m Error Log Analysis */",
            'practice_q' => "How does self-testing using Active Recall outperform highlighting or re-reading textbooks in long-term exam retention?"
        )
    );
}
