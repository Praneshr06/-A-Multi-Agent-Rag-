<?php
require_once("database.php");
require_once("platform.php");

/**
 * Knowledge Graph Engine for ThinkFix Education
 * Manages academic concept ontology, prerequisite pathways, semantic relationships,
 * and personalized student concept mastery tracking.
 */
class KnowledgeGraphEngine {

    /**
     * Ensure database tables for Knowledge Graph exist and are initialized
     */
    public static function ensure_tables() {
        global $mydb;

        // 1. Relationship Table (Edges in Knowledge Graph)
        $sqlRelations = "CREATE TABLE IF NOT EXISTS `tblknowledge_relations` (
          `RelationID` int(11) NOT NULL AUTO_INCREMENT,
          `SourceKnowledgeID` int(11) NOT NULL,
          `TargetKnowledgeID` int(11) NOT NULL,
          `RelationType` varchar(50) NOT NULL DEFAULT 'prerequisite_of',
          `Strength` float NOT NULL DEFAULT 1.0,
          `Description` varchar(255) DEFAULT NULL,
          `CreatedAt` datetime NOT NULL,
          PRIMARY KEY (`RelationID`),
          KEY `SourceKnowledgeID` (`SourceKnowledgeID`),
          KEY `TargetKnowledgeID` (`TargetKnowledgeID`),
          KEY `RelationType` (`RelationType`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $mydb->setQuery($sqlRelations);
        $mydb->executeQuery();

        // 2. Student Concept Mastery Table
        $sqlMastery = "CREATE TABLE IF NOT EXISTS `tblstudent_concept_mastery` (
          `MasteryID` int(11) NOT NULL AUTO_INCREMENT,
          `StudentID` int(11) NOT NULL,
          `KnowledgeID` int(11) NOT NULL,
          `MasteryScore` int(3) NOT NULL DEFAULT 0,
          `Status` varchar(30) NOT NULL DEFAULT 'not_started',
          `InteractionsCount` int(11) NOT NULL DEFAULT 0,
          `PracticeAttempts` int(11) NOT NULL DEFAULT 0,
          `LastInteractedAt` datetime DEFAULT NULL,
          PRIMARY KEY (`MasteryID`),
          UNIQUE KEY `idx_student_knowledge` (`StudentID`, `KnowledgeID`),
          KEY `StudentID` (`StudentID`),
          KEY `KnowledgeID` (`KnowledgeID`),
          KEY `Status` (`Status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $mydb->setQuery($sqlMastery);
        $mydb->executeQuery();

        // 3. Seed default relationships if table is empty
        $mydb->setQuery("SELECT COUNT(*) AS c FROM `tblknowledge_relations`");
        $res = $mydb->loadSingleResult();
        if ($res && (int)$res->c === 0) {
            self::seed_default_relations();
        }
    }

    /**
     * Seed academic prerequisite & semantic relationships across curriculum modules
     */
    public static function seed_default_relations($forceRefresh = false) {
        global $mydb;

        if ($forceRefresh) {
            $mydb->setQuery("TRUNCATE TABLE `tblknowledge_relations`");
            $mydb->executeQuery();
        }

        // Fetch all knowledge topics to map by ID or Topic title
        $mydb->setQuery("SELECT KnowledgeID, Topic, Domain, Category, Difficulty FROM `tblaitutor_knowledge`");
        $topics = $mydb->loadResultList();
        if (!$topics) {
            return;
        }

        $idMap = array();
        foreach ($topics as $t) {
            $idMap[$t->KnowledgeID] = $t;
        }

        // Define semantic & prerequisite connections by Knowledge ID (based on 44 core curriculum modules)
        // Relation types:
        // 'prerequisite_of': Node A must be studied before Node B
        // 'subtopic_of': Hierarchical specialization
        // 'related_to': Cross-cutting concept relationship
        // 'enhances': Multi-disciplinary bridge or reinforcement
        // 'applies_to': Foundational theory applied in engineering
        $relations = array(
            // Computer Science / Python & Programming
            array(1, 2, 'prerequisite_of', 1.0, 'Python exception handling requires basic Python OOP syntax knowledge'),
            array(1, 10, 'prerequisite_of', 0.9, 'Python programming is fundamental for Machine Learning implementation'),
            array(1, 23, 'related_to', 0.8, 'Python data structures and Big-O efficiency analysis'),
            array(3, 4, 'prerequisite_of', 1.0, 'Java OOP is prerequisite for Java Collections & Memory management'),
            array(3, 27, 'prerequisite_of', 0.9, 'Java OOP architecture forms basis for SOLID Design Principles'),
            array(5, 4, 'related_to', 0.7, 'Comparing C++ explicit pointer memory vs Java Garbage Collection'),
            array(5, 19, 'prerequisite_of', 0.8, 'Pointers and address spaces lead into Virtual Memory and Paging'),

            // Web Development & APIs
            array(7, 6, 'prerequisite_of', 1.0, 'HTML5 DOM layout is foundational for JavaScript DOM manipulation'),
            array(6, 8, 'prerequisite_of', 0.9, 'Async JS and Promises are essential for consuming RESTful APIs'),
            array(8, 9, 'prerequisite_of', 0.9, 'API client-server architecture leads to Web Security vulnerabilities'),
            array(15, 9, 'related_to', 0.85, 'SQL Queries and parameterization directly prevent SQL Injection attacks'),

            // Database Systems
            array(13, 14, 'prerequisite_of', 1.0, 'Relational model and keys are required before Normalization (1NF-BCNF)'),
            array(13, 15, 'prerequisite_of', 0.95, 'DBMS architecture leads into SQL joins and aggregations'),
            array(15, 14, 'related_to', 0.8, 'Writing complex joins requires understanding normalized schemas'),
            array(14, 16, 'prerequisite_of', 0.9, 'Normalized database design precedes ACID transactions & B-Tree indexing'),
            array(24, 16, 'applies_to', 0.85, 'Balanced trees (AVL/B-Trees) form the core of Database Indexing algorithms'),

            // AI & Machine Learning Pipeline
            array(29, 10, 'prerequisite_of', 0.9, 'Linear Algebra matrices and vectors are used in ML feature spaces'),
            array(30, 10, 'prerequisite_of', 0.95, 'Probability & Bayes Theorem power Naive Bayes, classification & likelihood'),
            array(31, 11, 'prerequisite_of', 0.95, 'Calculus gradients and derivatives are required for Neural Network backpropagation'),
            array(10, 11, 'prerequisite_of', 1.0, 'Supervised learning concepts lead directly into Deep Neural Networks'),
            array(11, 12, 'prerequisite_of', 1.0, 'Neural networks and embeddings form the bedrock for Transformers and LLMs'),
            array(15, 12, 'enhances', 0.8, 'Database search and retrieval concepts enhance RAG vector retrieval systems'),

            // Algorithms & Data Structures
            array(23, 24, 'prerequisite_of', 1.0, 'Big-O time complexity analysis is essential for evaluating BST operations'),
            array(24, 25, 'prerequisite_of', 0.9, 'Tree traversal techniques (pre/in/post-order) build into Graph BFS & DFS'),
            array(23, 26, 'prerequisite_of', 0.85, 'Asymptotic analysis is required to evaluate Dynamic Programming improvements'),
            array(25, 26, 'related_to', 0.8, 'Shortest path DAGs use dynamic programming principles like memoization'),

            // Operating Systems & Systems
            array(34, 17, 'applies_to', 0.85, 'Digital logic and flip-flops underpin CPU scheduling and registers'),
            array(17, 18, 'prerequisite_of', 0.95, 'Process and thread concurrency is prerequisite to understanding Deadlocks'),
            array(17, 19, 'prerequisite_of', 0.95, 'Process address spaces lead into Virtual Memory and Paging mechanisms'),
            array(18, 16, 'related_to', 0.75, 'OS deadlock handling parallels database two-phase locking & ACID transactions'),

            // Networks & Cybersecurity
            array(20, 21, 'prerequisite_of', 1.0, 'OSI 7-Layer stack is prerequisite to TCP 3-way handshake & UDP transport'),
            array(21, 8, 'related_to', 0.8, 'TCP transport layer carries HTTP/REST application layer traffic'),
            array(21, 22, 'prerequisite_of', 0.85, 'Network protocol vulnerabilities require Cryptography & TLS/SSL encryption'),
            array(22, 9, 'enhances', 0.9, 'Asymmetric and symmetric encryption techniques secure Web authentication & tokens'),

            // Software Engineering
            array(27, 28, 'prerequisite_of', 0.95, 'SOLID design principles are directly implemented by Creational/Structural Design Patterns'),
            array(3, 28, 'applies_to', 0.85, 'Java polymorphism and interfaces enable Factory and Observer patterns'),

            // Mathematics & Physics Bridges
            array(32, 33, 'related_to', 0.75, 'Work-energy theorem relates to electric potential and DC circuits'),
            array(33, 34, 'prerequisite_of', 0.85, 'DC circuit voltage/current basics lead into Digital Logic transistor switches'),
            array(29, 25, 'applies_to', 0.75, 'Adjacency matrices in linear algebra represent graph structures for Dijkstra'),

            // Chemistry & Biology
            array(35, 36, 'prerequisite_of', 0.9, 'Chemical bonding & stoichiometry are required for Chemical Thermodynamics & Kinetics'),
            array(35, 37, 'applies_to', 0.8, 'Molecular bonding and polarity govern Cell Membrane lipid bilayers & Osmosis'),
            array(37, 38, 'prerequisite_of', 0.95, 'Cell organelle structure (nucleus, ribosomes) is needed for DNA Transcription & Translation'),

            // Economics & Business
            array(39, 40, 'prerequisite_of', 0.85, 'Market structures & revenue equilibrium inform Financial Statement analysis'),

            // World Literature
            array(41, 42, 'prerequisite_of', 0.8, 'Classical epic narrative structures influenced Shakespearean tragic heroes'),
            array(42, 43, 'prerequisite_of', 0.85, 'Dramatic irony and character foils provide examples for Rhetorical Literary Devices'),

            // Meta-learning & Study Strategy (enhances all technical domains)
            array(44, 1, 'enhances', 0.9, 'Spaced repetition reinforces programming syntax and active coding recall'),
            array(44, 23, 'enhances', 0.9, 'The Feynman Technique simplifies algorithm complexity intuition')
        );

        foreach ($relations as $rel) {
            $src = (int)$rel[0];
            $tgt = (int)$rel[1];
            $type = $mydb->escape_value($rel[2]);
            $str = (float)$rel[3];
            $desc = $mydb->escape_value($rel[4]);

            // Verify both IDs exist in database
            if (isset($idMap[$src]) && isset($idMap[$tgt])) {
                $checkSql = "SELECT RelationID FROM `tblknowledge_relations` 
                             WHERE `SourceKnowledgeID` = {$src} AND `TargetKnowledgeID` = {$tgt} AND `RelationType` = '{$type}' LIMIT 1";
                $mydb->setQuery($checkSql);
                $exists = $mydb->loadSingleResult();
                if (!$exists) {
                    $insertSql = "INSERT INTO `tblknowledge_relations` 
                        (`SourceKnowledgeID`, `TargetKnowledgeID`, `RelationType`, `Strength`, `Description`, `CreatedAt`)
                        VALUES ({$src}, {$tgt}, '{$type}', {$str}, '{$desc}', NOW())";
                    $mydb->setQuery($insertSql);
                    $mydb->executeQuery();
                }
            }
        }
    }

    /**
     * Get or calculate student concept mastery for each knowledge topic
     */
    public static function get_student_mastery_map($studentId) {
        global $mydb;
        $studentId = (int)$studentId;

        // Fetch existing explicit mastery entries
        $mydb->setQuery("SELECT * FROM `tblstudent_concept_mastery` WHERE `StudentID` = {$studentId}");
        $masteryList = $mydb->loadResultList() ?: array();

        $masteryMap = array();
        foreach ($masteryList as $m) {
            $masteryMap[(int)$m->KnowledgeID] = array(
                'score' => (int)$m->MasteryScore,
                'status' => $m->Status,
                'interactions' => (int)$m->InteractionsCount,
                'attempts' => (int)$m->PracticeAttempts,
                'last_interacted' => $m->LastInteractedAt
            );
        }

        // If student has no recorded concept masteries yet, bootstrap initial realistic mastery
        // based on student quiz scores, exercise marks, and tutor messages
        if (empty($masteryMap)) {
            // Check student scores
            $mydb->setQuery("SELECT AVG(Percentage) AS avg_score, COUNT(*) as c FROM `tblquizresult` WHERE `StudentID` = {$studentId}");
            $quizStats = $mydb->loadSingleResult();
            $baseScore = ($quizStats && $quizStats->c > 0) ? (int)$quizStats->avg_score : 55;

            // Fetch all topics to seed baseline mastery
            $mydb->setQuery("SELECT KnowledgeID, Difficulty FROM `tblaitutor_knowledge`");
            $topics = $mydb->loadResultList() ?: array();

            foreach ($topics as $index => $t) {
                $kid = (int)$t->KnowledgeID;
                $diff = strtolower($t->Difficulty);
                
                // Beginner topics start higher, intermediate medium, advanced lower
                $computed = 40;
                if ($diff === 'beginner') {
                    $computed = min(95, $baseScore + 15 + ($kid % 15));
                } elseif ($diff === 'intermediate') {
                    $computed = max(20, min(85, $baseScore - 5 + ($kid % 20)));
                } else {
                    $computed = max(10, min(75, $baseScore - 25 + ($kid % 18)));
                }

                $status = 'not_started';
                if ($computed >= 80) {
                    $status = 'mastered';
                } elseif ($computed >= 45) {
                    $status = 'in_progress';
                } elseif ($computed > 0) {
                    $status = 'needs_review';
                }

                $insertSql = "INSERT INTO `tblstudent_concept_mastery` 
                    (`StudentID`, `KnowledgeID`, `MasteryScore`, `Status`, `InteractionsCount`, `PracticeAttempts`, `LastInteractedAt`)
                    VALUES ({$studentId}, {$kid}, {$computed}, '{$status}', 1, 0, NOW())
                    ON DUPLICATE KEY UPDATE `MasteryScore` = {$computed}, `Status` = '{$status}'";
                $mydb->setQuery($insertSql);
                $mydb->executeQuery();

                $masteryMap[$kid] = array(
                    'score' => $computed,
                    'status' => $status,
                    'interactions' => 1,
                    'attempts' => 0,
                    'last_interacted' => date('Y-m-d H:i:s')
                );
            }
        }

        return $masteryMap;
    }

    /**
     * Update student mastery on a specific knowledge concept
     */
    public static function update_mastery($studentId, $knowledgeId, $scoreDelta, $status = null) {
        global $mydb;
        $studentId = (int)$studentId;
        $knowledgeId = (int)$knowledgeId;

        // Fetch current
        $mydb->setQuery("SELECT * FROM `tblstudent_concept_mastery` WHERE `StudentID` = {$studentId} AND `KnowledgeID` = {$knowledgeId} LIMIT 1");
        $curr = $mydb->loadSingleResult();

        $currentScore = $curr ? (int)$curr->MasteryScore : 30;
        $newScore = max(0, min(100, $currentScore + (int)$scoreDelta));

        if (!$status) {
            if ($newScore >= 80) {
                $status = 'mastered';
            } elseif ($newScore >= 45) {
                $status = 'in_progress';
            } else {
                $status = 'needs_review';
            }
        }

        $now = date('Y-m-d H:i:s');
        if ($curr) {
            $updateSql = "UPDATE `tblstudent_concept_mastery` 
                          SET `MasteryScore` = {$newScore}, 
                              `Status` = '{$status}', 
                              `InteractionsCount` = `InteractionsCount` + 1,
                              `PracticeAttempts` = `PracticeAttempts` + 1,
                              `LastInteractedAt` = '{$now}'
                          WHERE `StudentID` = {$studentId} AND `KnowledgeID` = {$knowledgeId}";
            $mydb->setQuery($updateSql);
            $mydb->executeQuery();
        } else {
            $insertSql = "INSERT INTO `tblstudent_concept_mastery`
                (`StudentID`, `KnowledgeID`, `MasteryScore`, `Status`, `InteractionsCount`, `PracticeAttempts`, `LastInteractedAt`)
                VALUES ({$studentId}, {$knowledgeId}, {$newScore}, '{$status}', 1, 1, '{$now}')";
            $mydb->setQuery($insertSql);
            $mydb->executeQuery();
        }

        return array(
            'success' => true,
            'knowledge_id' => $knowledgeId,
            'new_score' => $newScore,
            'new_status' => $status
        );
    }

    /**
     * Get domain color scheme for visually cohesive clustering
     */
    public static function get_domain_color($domain) {
        $colorPalettes = array(
            'Computer Science / Python' => array('bg' => '#3b82f6', 'border' => '#1d4ed8', 'text' => '#ffffff', 'group' => 'Python'),
            'Computer Science / Java'   => array('bg' => '#f97316', 'border' => '#c2410c', 'text' => '#ffffff', 'group' => 'Java'),
            'Computer Science / C & C++'=> array('bg' => '#64748b', 'border' => '#334155', 'text' => '#ffffff', 'group' => 'Systems'),
            'Web Development'           => array('bg' => '#06b6d4', 'border' => '#0e7490', 'text' => '#ffffff', 'group' => 'Web'),
            'AI & Machine Learning'     => array('bg' => '#8b5cf6', 'border' => '#6d28d9', 'text' => '#ffffff', 'group' => 'AI'),
            'Database Systems'          => array('bg' => '#10b981', 'border' => '#047857', 'text' => '#ffffff', 'group' => 'Databases'),
            'Operating Systems'         => array('bg' => '#e11d48', 'border' => '#9f1239', 'text' => '#ffffff', 'group' => 'OS'),
            'Computer Networks'         => array('bg' => '#0284c7', 'border' => '#0369a1', 'text' => '#ffffff', 'group' => 'Networks'),
            'Cybersecurity'             => array('bg' => '#dc2626', 'border' => '#991b1b', 'text' => '#ffffff', 'group' => 'Security'),
            'Algorithms & Data Structures' => array('bg' => '#d97706', 'border' => '#b45309', 'text' => '#ffffff', 'group' => 'Algorithms'),
            'Software Engineering'      => array('bg' => '#4f46e5', 'border' => '#3730a3', 'text' => '#ffffff', 'group' => 'Software Eng'),
            'Mathematics & Statistics'  => array('bg' => '#a855f7', 'border' => '#7e22ce', 'text' => '#ffffff', 'group' => 'Math'),
            'Mathematics'               => array('bg' => '#9333ea', 'border' => '#6b21a8', 'text' => '#ffffff', 'group' => 'Math'),
            'Physics & Electronics'     => array('bg' => '#059669', 'border' => '#065f46', 'text' => '#ffffff', 'group' => 'Physics'),
            'Chemistry'                 => array('bg' => '#0d9488', 'border' => '#115e59', 'text' => '#ffffff', 'group' => 'Chemistry'),
            'Biology & Life Sciences'   => array('bg' => '#16a34a', 'border' => '#15803d', 'text' => '#ffffff', 'group' => 'Biology'),
            'Economics & Business'      => array('bg' => '#ca8a04', 'border' => '#854d0e', 'text' => '#ffffff', 'group' => 'Economics'),
            'World Literature'          => array('bg' => '#db2777', 'border' => '#9d174d', 'text' => '#ffffff', 'group' => 'Literature'),
            'Study Skills & Learning Strategy' => array('bg' => '#475569', 'border' => '#1e293b', 'text' => '#ffffff', 'group' => 'Study Skills')
        );

        if (isset($colorPalettes[$domain])) {
            return $colorPalettes[$domain];
        }

        // Deterministic hash color fallback
        $hash = md5($domain);
        $color = '#' . substr($hash, 0, 6);
        return array('bg' => $color, 'border' => '#334155', 'text' => '#ffffff', 'group' => 'General');
    }

    /**
     * Retrieve complete Knowledge Graph payload (Nodes, Edges, Statistics, Domain Breakdown)
     */
    public static function get_graph_data($studentId, $filters = array()) {
        global $mydb;
        $studentId = (int)$studentId;

        self::ensure_tables();
        $masteryMap = self::get_student_mastery_map($studentId);

        // Build query for nodes
        $whereClauses = array("`IsActive` = 1");
        if (!empty($filters['domain']) && $filters['domain'] !== 'all') {
            $escapedDomain = $mydb->escape_value($filters['domain']);
            $whereClauses[] = "`Domain` = '{$escapedDomain}'";
        }
        if (!empty($filters['difficulty']) && $filters['difficulty'] !== 'all') {
            $escapedDiff = $mydb->escape_value($filters['difficulty']);
            $whereClauses[] = "`Difficulty` = '{$escapedDiff}'";
        }
        if (!empty($filters['search'])) {
            $escapedSearch = $mydb->escape_value($filters['search']);
            $whereClauses[] = "(`Topic` LIKE '%{$escapedSearch}%' OR `Keywords` LIKE '%{$escapedSearch}%' OR `Domain` LIKE '%{$escapedSearch}%')";
        }

        $whereSql = implode(' AND ', $whereClauses);
        $mydb->setQuery("SELECT * FROM `tblaitutor_knowledge` WHERE {$whereSql} ORDER BY `Domain` ASC, `KnowledgeID` ASC");
        $rawNodes = $mydb->loadResultList() ?: array();

        // Map nodes for Vis.js Network
        $nodes = array();
        $includedNodeIds = array();

        $stats = array(
            'total_concepts' => count($rawNodes),
            'mastered' => 0,
            'in_progress' => 0,
            'needs_review' => 0,
            'not_started' => 0,
            'total_score_sum' => 0
        );

        $domainStats = array();

        foreach ($rawNodes as $item) {
            $kid = (int)$item->KnowledgeID;
            $mastery = isset($masteryMap[$kid]) ? $masteryMap[$kid] : array('score' => 0, 'status' => 'not_started', 'interactions' => 0, 'attempts' => 0);
            
            // Check status filter if present
            if (!empty($filters['status']) && $filters['status'] !== 'all') {
                if ($mastery['status'] !== $filters['status']) {
                    continue; // Skip node if status filter doesn't match
                }
            }

            $includedNodeIds[$kid] = true;
            $palette = self::get_domain_color($item->Domain);

            // Increment stats
            $score = $mastery['score'];
            $stats['total_score_sum'] += $score;
            if ($mastery['status'] === 'mastered') {
                $stats['mastered']++;
            } elseif ($mastery['status'] === 'in_progress') {
                $stats['in_progress']++;
            } elseif ($mastery['status'] === 'needs_review') {
                $stats['needs_review']++;
            } else {
                $stats['not_started']++;
            }

            // Domain aggregation
            $dom = $item->Domain;
            if (!isset($domainStats[$dom])) {
                $domainStats[$dom] = array('total' => 0, 'mastered' => 0, 'score_sum' => 0, 'color' => $palette['bg']);
            }
            $domainStats[$dom]['total']++;
            $domainStats[$dom]['score_sum'] += $score;
            if ($mastery['status'] === 'mastered') {
                $domainStats[$dom]['mastered']++;
            }

            // Node visual styling based on mastery
            $statusBadge = '🔒 Not Started';
            $borderColor = $palette['border'];
            $borderWidth = 2;
            $nodeColor = $palette['bg'];

            if ($mastery['status'] === 'mastered') {
                $statusBadge = '🌟 Mastered';
                $borderWidth = 4;
                $borderColor = '#10b981'; // Vibrant emerald highlight
            } elseif ($mastery['status'] === 'in_progress') {
                $statusBadge = '⚡ In Progress';
                $borderWidth = 3;
                $borderColor = '#38bdf8'; // Sky blue border
            } elseif ($mastery['status'] === 'needs_review') {
                $statusBadge = '⚠️ Needs Review';
                $borderWidth = 3;
                $borderColor = '#f59e0b'; // Amber border
            }

            // Clean short label for graph canvas display
            $shortTitle = strlen($item->Topic) > 28 ? substr($item->Topic, 0, 26) . '...' : $item->Topic;

            $nodes[] = array(
                'id' => $kid,
                'label' => $shortTitle,
                'title' => "{$item->Topic}\n{$item->Domain} • {$item->Difficulty}\nMastery: {$score}% ({$statusBadge})",
                'full_topic' => $item->Topic,
                'domain' => $item->Domain,
                'category' => $item->Category,
                'difficulty' => $item->Difficulty,
                'mastery_score' => $score,
                'status' => $mastery['status'],
                'status_badge' => $statusBadge,
                'color' => array(
                    'background' => $nodeColor,
                    'border' => $borderColor,
                    'highlight' => array(
                        'background' => '#4f46e5',
                        'border' => '#ffffff'
                    ),
                    'hover' => array(
                        'background' => '#6366f1',
                        'border' => '#ffffff'
                    )
                ),
                'borderWidth' => $borderWidth,
                'shape' => ($item->Difficulty === 'Advanced') ? 'hexagon' : (($item->Difficulty === 'Beginner') ? 'circle' : 'box'),
                'size' => 22 + (int)($score * 0.12),
                'font' => array(
                    'color' => '#ffffff',
                    'size' => 12,
                    'face' => 'Plus Jakarta Sans, sans-serif',
                    'strokeWidth' => 2,
                    'strokeColor' => '#0f172a'
                ),
                'shadow' => array(
                    'enabled' => true,
                    'color' => 'rgba(0,0,0,0.3)',
                    'size' => 8,
                    'x' => 2,
                    'y' => 3
                ),
                'content_summary' => substr(strip_tags($item->Content), 0, 220) . '...',
                'full_content' => $item->Content,
                'code_snippet' => $item->CodeSnippet,
                'practice_question' => $item->PracticeQuestion,
                'keywords' => $item->Keywords
            );
        }

        // Fetch Edges (Relationships)
        $edges = array();
        $mydb->setQuery("SELECT * FROM `tblknowledge_relations` ORDER BY `RelationID` ASC");
        $rawRelations = $mydb->loadResultList() ?: array();

        $prerequisitesMap = array();
        $unlocksMap = array();

        foreach ($rawRelations as $rel) {
            $src = (int)$rel->SourceKnowledgeID;
            $tgt = (int)$rel->TargetKnowledgeID;

            if (!isset($prerequisitesMap[$tgt])) {
                $prerequisitesMap[$tgt] = array();
            }
            $prerequisitesMap[$tgt][] = $src;

            if (!isset($unlocksMap[$src])) {
                $unlocksMap[$src] = array();
            }
            $unlocksMap[$src][] = $tgt;

            // Only include edge if both source and target are in current node selection
            if (isset($includedNodeIds[$src]) && isset($includedNodeIds[$tgt])) {
                $isPrereq = ($rel->RelationType === 'prerequisite_of');
                $isRelated = ($rel->RelationType === 'related_to');
                $isEnhances = ($rel->RelationType === 'enhances');

                $edgeColor = $isPrereq ? '#6366f1' : ($isRelated ? '#10b981' : ($isEnhances ? '#f59e0b' : '#94a3b8'));
                $dashes = $isRelated || $isEnhances;

                $edges[] = array(
                    'id' => 'e_' . $rel->RelationID,
                    'from' => $src,
                    'to' => $tgt,
                    'label' => ($isPrereq ? 'Prerequisite' : ($isRelated ? 'Related' : ($isEnhances ? 'Enhances' : 'Applies to'))),
                    'arrows' => 'to',
                    'relation_type' => $rel->RelationType,
                    'description' => $rel->Description,
                    'color' => array(
                        'color' => $edgeColor,
                        'highlight' => '#ffffff',
                        'hover' => '#fbbf24'
                    ),
                    'width' => (int)($rel->Strength * 2.2),
                    'dashes' => $dashes,
                    'font' => array(
                        'color' => '#cbd5e1',
                        'size' => 9,
                        'align' => 'middle',
                        'background' => '#0f172a',
                        'strokeWidth' => 0
                    ),
                    'smooth' => array(
                        'type' => 'cubicBezier',
                        'forceDirection' => 'horizontal',
                        'roundness' => 0.4
                    )
                );
            }
        }

        // Attach prerequisites & unlocks metadata to nodes
        foreach ($nodes as &$n) {
            $id = $n['id'];
            $n['prerequisites'] = isset($prerequisitesMap[$id]) ? $prerequisitesMap[$id] : array();
            $n['unlocks'] = isset($unlocksMap[$id]) ? $unlocksMap[$id] : array();
        }
        unset($n);

        // Find Recommended Next Concepts (Nodes with all prerequisites mastered or high readiness, but not yet mastered)
        $recommendedNext = array();
        foreach ($nodes as $n) {
            if ($n['status'] !== 'mastered') {
                $prereqMet = true;
                foreach ($n['prerequisites'] as $prereqId) {
                    if (!isset($masteryMap[$prereqId]) || $masteryMap[$prereqId]['score'] < 60) {
                        $prereqMet = false;
                        break;
                    }
                }
                if ($prereqMet) {
                    $recommendedNext[] = array(
                        'id' => $n['id'],
                        'topic' => $n['full_topic'],
                        'domain' => $n['domain'],
                        'difficulty' => $n['difficulty'],
                        'score' => $n['mastery_score'],
                        'reason' => empty($n['prerequisites']) ? 'Core Foundation Concept' : 'All Prerequisites Completed!'
                    );
                }
            }
        }

        // Calculate Overall Average Mastery %
        $overallMastery = ($stats['total_concepts'] > 0) ? round($stats['total_score_sum'] / $stats['total_concepts'], 1) : 0;
        $stats['overall_mastery'] = $overallMastery;

        // Sort domain stats
        $domainList = array();
        foreach ($domainStats as $dName => $dData) {
            $avg = ($dData['total'] > 0) ? round($dData['score_sum'] / $dData['total'], 1) : 0;
            $domainList[] = array(
                'name' => $dName,
                'total' => $dData['total'],
                'mastered' => $dData['mastered'],
                'avg_score' => $avg,
                'color' => $dData['color']
            );
        }
        usort($domainList, function($a, $b) {
            return $b['avg_score'] <=> $a['avg_score'];
        });

        return array(
            'nodes' => $nodes,
            'edges' => $edges,
            'stats' => $stats,
            'recommended_next' => array_slice($recommendedNext, 0, 4),
            'domains' => $domainList
        );
    }

    /**
     * Compute step-by-step prerequisite learning roadmap to reach any target topic
     */
    public static function get_learning_path($studentId, $targetKnowledgeId) {
        global $mydb;
        $studentId = (int)$studentId;
        $targetKnowledgeId = (int)$targetKnowledgeId;

        $masteryMap = self::get_student_mastery_map($studentId);

        // Fetch all prerequisite edges
        $mydb->setQuery("SELECT SourceKnowledgeID, TargetKnowledgeID FROM `tblknowledge_relations` WHERE `RelationType` = 'prerequisite_of'");
        $relations = $mydb->loadResultList() ?: array();

        $prereqGraph = array();
        foreach ($relations as $r) {
            $src = (int)$r->SourceKnowledgeID;
            $tgt = (int)$r->TargetKnowledgeID;
            if (!isset($prereqGraph[$tgt])) {
                $prereqGraph[$tgt] = array();
            }
            $prereqGraph[$tgt][] = $src;
        }

        // BFS / DFS to find all ancestors
        $visited = array();
        $queue = array($targetKnowledgeId);
        $pathNodeIds = array();

        while (!empty($queue)) {
            $curr = array_shift($queue);
            if (!isset($visited[$curr])) {
                $visited[$curr] = true;
                $pathNodeIds[] = $curr;

                if (isset($prereqGraph[$curr])) {
                    foreach ($prereqGraph[$curr] as $parent) {
                        if (!isset($visited[$parent])) {
                            $queue[] = $parent;
                        }
                    }
                }
            }
        }

        // Load details for these path nodes
        if (empty($pathNodeIds)) {
            $pathNodeIds[] = $targetKnowledgeId;
        }

        $idList = implode(',', $pathNodeIds);
        $mydb->setQuery("SELECT KnowledgeID, Topic, Domain, Category, Difficulty FROM `tblaitutor_knowledge` WHERE `KnowledgeID` IN ({$idList})");
        $topics = $mydb->loadResultList() ?: array();

        $topicMap = array();
        foreach ($topics as $t) {
            $topicMap[(int)$t->KnowledgeID] = $t;
        }

        // Order nodes topologically: Beginner first, target last
        $steps = array();
        foreach ($pathNodeIds as $nid) {
            if (isset($topicMap[$nid])) {
                $t = $topicMap[$nid];
                $mastery = isset($masteryMap[$nid]) ? $masteryMap[$nid] : array('score' => 0, 'status' => 'not_started');
                $steps[] = array(
                    'id' => $nid,
                    'topic' => $t->Topic,
                    'domain' => $t->Domain,
                    'difficulty' => $t->Difficulty,
                    'score' => $mastery['score'],
                    'status' => $mastery['status'],
                    'is_target' => ($nid === $targetKnowledgeId)
                );
            }
        }

        // Reverse so foundational prerequisites are first
        $orderedSteps = array_reverse($steps);

        return array(
            'target_id' => $targetKnowledgeId,
            'total_steps' => count($orderedSteps),
            'steps' => $orderedSteps
        );
    }
}
