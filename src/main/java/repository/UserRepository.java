package com.mmart.backend.repository;

import org.springframework.data.jpa.repository.JpaRepository;
import com.mmart.backend.model.User;

public interface UserRepository extends JpaRepository<User, Integer> {

    User findByEmail(String Email);
}