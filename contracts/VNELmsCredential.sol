// SPDX-License-Identifier: MIT
pragma solidity ^0.8.20;

/**
 * @title VNELmsCredential - Chứng chỉ khóa học và huy hiệu của VNEconomics LMS
 * @notice Phát triển từ VNECertificateNFT của vneconomics.com, với ba điểm khác:
 *   1. Chỉ ví được cấp quyền (issuer) mới cấp được. Ở hợp đồng cũ ai cũng tự đúc được "certificate".
 *   2. NFT gắn chặt với ví người nhận (ERC-5192), không chuyển nhượng hay mua bán được.
 *   3. Người cấp thu hồi được khi cấp nhầm; người nhận tự hủy được NFT của mình.
 * Không ghi tên, email hay MSSV lên chuỗi: chỉ có dấu vân tay SHA-256 và mã tra cứu.
 */
contract VNELmsCredential {
    string public constant name = "VNEconomics LMS Credential";
    string public constant symbol = "VNE-LMS";
    /// @notice Máy chủ LMS gọi hàm này để chắc chắn địa chỉ được khai là đúng loại hợp đồng.
    uint256 public constant CREDENTIAL_VERSION = 1;
    uint256 public constant MAX_BATCH = 50;

    address public owner;
    address public pendingOwner;
    string public baseURI;
    uint256 public lastTokenId;

    mapping(address => bool) public isIssuer;
    mapping(uint256 => address) private _owners;
    mapping(address => uint256) private _balances;
    mapping(uint256 => string) private _codes;
    mapping(uint256 => bytes32) public proofOf;
    mapping(bytes32 => uint256) public tokenIdOf;
    mapping(bytes32 => bool) public revoked;

    event Transfer(address indexed from, address indexed to, uint256 indexed tokenId);
    event Approval(address indexed owner, address indexed approved, uint256 indexed tokenId);
    event ApprovalForAll(address indexed owner, address indexed operator, bool approved);
    event Locked(uint256 tokenId);
    event BatchMetadataUpdate(uint256 fromTokenId, uint256 toTokenId);
    event CredentialIssued(uint256 indexed tokenId, address indexed to, bytes32 indexed proof, string code);
    event CredentialRevoked(uint256 indexed tokenId, bytes32 indexed proof);
    event IssuerChanged(address indexed account, bool allowed);
    event OwnershipTransferred(address indexed from, address indexed to);

    error NotOwner();
    error NotIssuer();
    error NotHolder();
    error Soulbound();
    error BadInput();
    error AlreadyIssued(bytes32 proof);
    error NoSuchToken();

    modifier onlyOwner() {
        if (msg.sender != owner) revert NotOwner();
        _;
    }

    modifier onlyIssuer() {
        if (!isIssuer[msg.sender]) revert NotIssuer();
        _;
    }

    constructor(string memory baseURI_) {
        owner = msg.sender;
        isIssuer[msg.sender] = true;
        baseURI = baseURI_;
        emit OwnershipTransferred(address(0), msg.sender);
        emit IssuerChanged(msg.sender, true);
    }

    // ----------------------------------------------------------------- Cấp và thu hồi

    /// @notice Cấp tối đa MAX_BATCH chứng chỉ hoặc huy hiệu trong một giao dịch.
    function issueBatch(address[] calldata to, bytes32[] calldata proofs, string[] calldata codes) external onlyIssuer {
        uint256 n = to.length;
        if (n == 0 || n > MAX_BATCH || proofs.length != n || codes.length != n) revert BadInput();
        uint256 id = lastTokenId;
        for (uint256 i = 0; i < n; i++) {
            bytes32 p = proofs[i];
            if (to[i] == address(0) || p == bytes32(0) || bytes(codes[i]).length == 0) revert BadInput();
            if (tokenIdOf[p] != 0 || revoked[p]) revert AlreadyIssued(p);
            id++;
            _owners[id] = to[i];
            _balances[to[i]]++;
            _codes[id] = codes[i];
            proofOf[id] = p;
            tokenIdOf[p] = id;
            emit Transfer(address(0), to[i], id);
            emit Locked(id);
            emit CredentialIssued(id, to[i], p, codes[i]);
        }
        lastTokenId = id;
    }

    /// @notice Thu hồi: NFT bị hủy và dấu vân tay này không bao giờ cấp lại được.
    function revoke(bytes32 proof) external onlyIssuer {
        uint256 id = tokenIdOf[proof];
        if (revoked[proof] || id == 0) revert NoSuchToken();
        revoked[proof] = true;
        if (_owners[id] != address(0)) _burn(id);
        emit CredentialRevoked(id, proof);
    }

    /// @notice Người nhận tự hủy NFT trong ví của mình.
    function burn(uint256 tokenId) external {
        if (ownerOf(tokenId) != msg.sender) revert NotHolder();
        _burn(tokenId);
    }

    function _burn(uint256 id) private {
        address holder = _owners[id];
        delete _owners[id];
        _balances[holder]--;
        emit Transfer(holder, address(0), id);
    }

    // ----------------------------------------------------------------- Tra cứu

    /// @notice Trạng thái của nhiều dấu vân tay trong một lần đọc. tokenId = 0 là chưa cấp; owner = 0 là đã hủy.
    function statusOf(bytes32[] calldata proofs)
        external
        view
        returns (uint256[] memory tokenIds, address[] memory owners, bool[] memory isRevoked)
    {
        uint256 n = proofs.length;
        tokenIds = new uint256[](n);
        owners = new address[](n);
        isRevoked = new bool[](n);
        for (uint256 i = 0; i < n; i++) {
            tokenIds[i] = tokenIdOf[proofs[i]];
            owners[i] = _owners[tokenIds[i]];
            isRevoked[i] = revoked[proofs[i]];
        }
    }

    function ownerOf(uint256 tokenId) public view returns (address) {
        address o = _owners[tokenId];
        if (o == address(0)) revert NoSuchToken();
        return o;
    }

    function balanceOf(address account) external view returns (uint256) {
        if (account == address(0)) revert BadInput();
        return _balances[account];
    }

    function tokenURI(uint256 tokenId) external view returns (string memory) {
        ownerOf(tokenId);
        return string.concat(baseURI, _codes[tokenId]);
    }

    /// @dev ERC-5192
    function locked(uint256 tokenId) external view returns (bool) {
        ownerOf(tokenId);
        return true;
    }

    /// @dev ERC-165, ERC-721, ERC-721 Metadata, ERC-5192, ERC-4906
    function supportsInterface(bytes4 id) external pure returns (bool) {
        return id == 0x01ffc9a7 || id == 0x80ac58cd || id == 0x5b5e139f || id == 0xb45a3c0e || id == 0x49064906;
    }

    // ----------------------------------------------------------------- Không chuyển nhượng

    function transferFrom(address, address, uint256) external pure {
        revert Soulbound();
    }

    function safeTransferFrom(address, address, uint256) external pure {
        revert Soulbound();
    }

    function safeTransferFrom(address, address, uint256, bytes calldata) external pure {
        revert Soulbound();
    }

    function approve(address, uint256) external pure {
        revert Soulbound();
    }

    function setApprovalForAll(address, bool) external pure {
        revert Soulbound();
    }

    function getApproved(uint256 tokenId) external view returns (address) {
        ownerOf(tokenId);
        return address(0);
    }

    function isApprovedForAll(address, address) external pure returns (bool) {
        return false;
    }

    // ----------------------------------------------------------------- Quản trị

    function setIssuer(address account, bool allowed) external onlyOwner {
        if (account == address(0)) revert BadInput();
        isIssuer[account] = allowed;
        emit IssuerChanged(account, allowed);
    }

    /// @notice Đổi địa chỉ metadata khi trang chuyển sang tên miền khác.
    function setBaseURI(string calldata baseURI_) external onlyOwner {
        baseURI = baseURI_;
        if (lastTokenId > 0) emit BatchMetadataUpdate(1, lastTokenId);
    }

    /// @notice Chuyển quyền chủ hai bước: ví mới phải tự gọi acceptOwnership.
    function transferOwnership(address to) external onlyOwner {
        pendingOwner = to;
    }

    function acceptOwnership() external {
        if (msg.sender != pendingOwner) revert NotOwner();
        emit OwnershipTransferred(owner, msg.sender);
        owner = msg.sender;
        pendingOwner = address(0);
    }
}
